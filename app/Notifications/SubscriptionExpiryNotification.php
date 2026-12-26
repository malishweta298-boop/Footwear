<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionExpiryNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $companyName,
        public string $expiryDate,
        public string $stage,
        public int $subscriptionId
    ) {
    }

    /**
     * Deliver through dashboard and email.
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Dashboard notification data.
     */
    public function toDatabase(object $notifiable): array
    {
        return $this->notificationData();
    }

    /**
     * Email notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $data = $this->notificationData();

        return (new MailMessage)
            ->subject($data['title'])
            ->greeting('Hello ' . ($notifiable->name ?? 'Administrator') . ',')
            ->line($data['message'])
            ->line('Company: ' . $this->companyName)
            ->line('Subscription expiry date: ' . $this->expiryDate)
            ->line('Please review the subscription and take the necessary action.')
            ->salutation('Regards, ZAPCODEX Footwear Team');
    }

    /**
     * Shared notification data.
     */
    public function toArray(object $notifiable): array
    {
        return $this->notificationData();
    }

    private function notificationData(): array
    {
        $details = [
            '7_days_before' => 'expires in 7 days',
            '3_days_before' => 'expires in 3 days',
            'expiry_day' => 'expires today',
            'after_expiry' => 'has expired',
        ];

        $description = $details[$this->stage]
            ?? 'requires subscription attention';

        return [
            'title' => 'Subscription Expiry Alert',
            'message' => $this->companyName . ' subscription ' . $description . '.',
            'company_name' => $this->companyName,
            'expiry_date' => $this->expiryDate,
            'stage' => $this->stage,
            'subscription_id' => $this->subscriptionId,
        ];
    }
}
