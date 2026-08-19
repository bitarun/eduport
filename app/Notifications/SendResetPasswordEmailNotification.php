<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendResetPasswordEmailNotification extends Notification
{
    use Queueable;

    public string $token;
    /**
     * Create a new notification instance.
     */
    public function __construct(string $token)
    {
        $this->token = $token;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('بازیابی رمزعبور')
            ->greeting('سلام!')
            ->line('شما این ایمیل را برای درخواست بازیابی رمزعبور خود دریافت کرده‌اید.')
            ->line('با کلیک روی دکمه‌ی زیر، به صفحه ی بازیابی رمزعبور هدایت می‌شوید.')
            ->action('بازیابی رمزعبور', route('password.reset', $this->token))
            ->line('اگر این درخواست از جانب شما نبوده، این ایمیل را نادیده بگیرید.')
            ->salutation('با احترام، Eduport.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
