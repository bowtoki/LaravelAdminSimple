<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Notifications\Messages\MailMessage;

class CustomResetPassword extends ResetPasswordNotification
{
    public function toMail($notifiable)
    {
        $url = url("/auth/reset-password/{$this->token}?email=" . urlencode($notifiable->email));

        return (new MailMessage)
            ->subject('Đặt lại mật khẩu của bạn')
            ->view('auth.reset-password', [ // <-- dùng Blade tùy chỉnh
                'url' => $url,
                'user' => $notifiable
            ]);
    }
}