<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class InviteUser extends Notification
{
    use Queueable;

    public $user;
    public $group_name;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $user, $group_name)
    {
        $this->user = $user;
        $this->group_name = $group_name;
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
            ->greeting('')
            ->line('グループ招待メール')
            ->action('Notification Action', url('/'))
            ->line($this->user->name . 'さんよりDemo-Hubのグループ' . $this->group_name . 'への招待が来ています!')
            ->line('Demo-Hubへログインして確認してください。');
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
