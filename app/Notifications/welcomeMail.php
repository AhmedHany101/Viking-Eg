<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class welcomeMail extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public $get_email;
    public $get_name;
    public $validation_token;

    public function __construct($get_email,$get_name,$validation_token)
    {
        $this->get_email=$get_email;
        $this->get_name=$get_name;
        $this->validation_token=$validation_token;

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
                    ->view('emails.welcome_page', [
                        'get_email' => $this->get_email,
                        'get_name' => $this->get_name,
                        'validation_token'=>$this->validation_token,
                        'activate_page'=>url('/activate_page'),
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
