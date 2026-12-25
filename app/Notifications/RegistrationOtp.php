<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationOtp extends Notification
{
    use Queueable;

    public function __construct(public string $otp)
    {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your ZeroFoodWaste verification code')
            ->view('emails.registration-otp', [
                'otp' => $this->otp,
            ])
            ->text('emails.registration-otp-text', [
                'otp' => $this->otp,
            ]);
    }
}
