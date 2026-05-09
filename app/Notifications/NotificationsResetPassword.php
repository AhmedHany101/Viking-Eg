<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NotificationsResetPassword extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public $get_email;
    public $token;
    public $get_name;

    public function __construct($get_email,$token,$get_name)
    {
        $this->get_email=$get_email;
        $this->token=$token;
        $this->get_name;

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
        Log::info('Preparing to send mail to: ' . $notifiable->email);

        return (new MailMessage)
                    ->view('emails.resetpassword', [
                        'get_email' => $this->get_email,
                        'token'=>$this->token,
                        'get_name'=>$this->get_name,
                        'resetpasswoed' => url("/password/reset/page/{$this->token}"),
                    ]);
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
