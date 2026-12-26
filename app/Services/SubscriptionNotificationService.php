<?php

namespace App\Services;

use App\Models\CentralCompany;
use App\Models\CompanySubscription;
use App\Models\SuperAdmin;
use App\Notifications\SubscriptionExpiryNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class SubscriptionNotificationService
{
    public function sendDueNotifications(): array
    {
        $sent = 0;
        $skipped = 0;
        $errors = [];

        $superAdmins = SuperAdmin::where('is_active', true)->get();

        $subscriptions = CompanySubscription::with('company')
            ->whereNotNull('expiry_date')
            ->get();

        foreach ($subscriptions as $subscription) {
            $company = $subscription->company;

            if (!$company || $company->status !== 'active') {
                $skipped++;
                continue;
            }

            $expiryDate = Carbon::parse($subscription->expiry_date)->startOfDay();
            $today = now()->startOfDay();

            $daysUntilExpiry = (int) $today->diffInDays($expiryDate, false);

            $stage = match ($daysUntilExpiry) {
                7 => '7_days_before',
                3 => '3_days_before',
                0 => 'expiry_day',
                -1 => 'after_expiry',
                default => null,
            };

            if (!$stage) {
                continue;
            }

            $notification = new SubscriptionExpiryNotification(
                companyName: $company->company_name,
                expiryDate: $expiryDate->format('d M Y'),
                stage: $stage,
                subscriptionId: (int) $subscription->id
            );

            // Notify active Super Admin accounts.
            foreach ($superAdmins as $admin) {
                try {
                    if ($this->alreadyNotified($admin, $subscription->id, $stage)) {
                        $skipped++;
                        continue;
                    }

                    $admin->notify($notification);
                    $sent++;
                } catch (\Throwable $e) {
                    report($e);
                    $errors[] = "Super Admin notification failed for subscription {$subscription->id}.";
                }
            }

            // Connect to this company's separate database.
            try {
                $this->configureTenantConnection($company);

                $owners = DB::connection('subscription_tenant')
                    ->table('users')
                    ->join(
                        'user_roles',
                        'users.id',
                        '=',
                        'user_roles.user_id'
                    )
                    ->join(
                        'roles',
                        'roles.id',
                        '=',
                        'user_roles.role_id'
                    )->whereIn('roles.role_code', ['OWNER', 'SUPER_ADMIN'])
                    ->where('roles.is_active', true)
                    ->where('users.is_active', true)
                    ->select('users.*')
                    ->distinct()
                    ->get();

                foreach ($owners as $owner) {
                    try {
                        if ($this->alreadyNotifiedForTenant(
                            $company,
                            $owner->id,
                            $subscription->id,
                            $stage
                        )) {
                            $skipped++;
                            continue;
                        }

                        $recipient = new \App\Models\User();
                        $recipient->setConnection('subscription_tenant');
                        $recipient->setRawAttributes((array) $owner, true);
                        $recipient->exists = true;

                        $recipient->notify($notification);
                        $sent++;
                    } catch (\Throwable $e) {
                        report($e);
                        $errors[] = "Owner notification failed for {$company->company_name}.";
                    }
                }
            } catch (\Throwable $e) {
                report($e);
                $errors[] = "Could not process tenant database for {$company->company_name}.";
            } finally {
                DB::purge('subscription_tenant');
            }
        }

        return [
            'sent' => $sent,
            'skipped' => $skipped,
            'errors' => $errors,
        ];
    }

    private function configureTenantConnection(CentralCompany $company): void
    {
        $mysqlConfig = config('database.connections.mysql');

        Config::set('database.connections.subscription_tenant', array_merge(
            $mysqlConfig,
            [
                'host' => $company->database_host,
                'port' => $company->database_port,
                'database' => $company->database_name,
                'username' => $company->database_username,
                'password' => $company->database_password,
            ]
        ));

        DB::purge('subscription_tenant');
    }

    private function alreadyNotified(
        object $recipient,
        int $subscriptionId,
        string $stage
    ): bool {
        return $recipient->notifications()
            ->where('type', SubscriptionExpiryNotification::class)
            ->where('data->subscription_id', $subscriptionId)
            ->where('data->stage', $stage)
            ->exists();
    }

    private function alreadyNotifiedForTenant(
        CentralCompany $company,
        int $userId,
        int $subscriptionId,
        string $stage
    ): bool {
        return DB::connection('subscription_tenant')
            ->table('notifications')
            ->where('notifiable_type', \App\Models\User::class)
            ->where('notifiable_id', $userId)
            ->where('type', SubscriptionExpiryNotification::class)
            ->where('data', 'like', '%"subscription_id":' . $subscriptionId . '%')
            ->where('data', 'like', '%"stage":"' . $stage . '"%')
            ->exists();
    }
}
