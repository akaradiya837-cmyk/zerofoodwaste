<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class BrandedPasswordReset extends ResetPassword
{
    protected function buildMailMessage(mixed $url): MailMessage
    {
        $expirationMinutes = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject('Reset your ZeroFoodWaste password')
            ->action('Reset Password', $url)
            ->view('emails.password-reset', [
                'resetUrl' => $url,
                'expirationMinutes' => $expirationMinutes,
            ])
            ->text('emails.password-reset-text', [
                'resetUrl' => $url,
                'expirationMinutes' => $expirationMinutes,
            ]);
    }
}
