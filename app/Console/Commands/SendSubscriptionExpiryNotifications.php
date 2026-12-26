<?php

namespace App\Console\Commands;

use App\Services\SubscriptionNotificationService;
use Illuminate\Console\Command;

class SendSubscriptionExpiryNotifications extends Command
{
    protected $signature = 'subscriptions:send-expiry-notifications';

    protected $description = 'Send subscription expiry reminders to Super Admins and Company Admins';

    public function handle(SubscriptionNotificationService $service): int
    {
        $this->info('Checking subscriptions for due expiry notifications...');

        try {
            $result = $service->sendDueNotifications();

            $this->newLine();
            $this->info('Subscription notification process completed.');
            $this->line('Notifications sent: ' . $result['sent']);
            $this->line('Notifications skipped: ' . $result['skipped']);

            if (!empty($result['errors'])) {
                $this->newLine();
                $this->warn('Some notifications could not be processed:');

                foreach ($result['errors'] as $error) {
                    $this->error($error);
                }

                return self::FAILURE;
            }

            return self::SUCCESS;
        } catch (\Throwable $e) {
            report($e);

            $this->error('Subscription notification process failed.');
            $this->error($e->getMessage());

            return self::FAILURE;
        }
    }
}
