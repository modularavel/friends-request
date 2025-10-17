<?php

namespace Modularavel\FriendsRequest\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Modularavel\FriendsRequest\Models\FriendRequest;

class FriendRequestReceived extends Notification
{
    use Queueable;

    public function __construct(
        public FriendRequest $friendRequest
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $senderName = $this->friendRequest->sender->name ?? 'Someone';

        return (new MailMessage)
            ->subject('New Friend Request')
            ->greeting("Hello {$notifiable->name}!")
            ->line("{$senderName} has sent you a friend request.")
            ->action('View Request', url('/friend-requests'))
            ->line('You can accept or reject this request from your friend requests page.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'friend_request_id' => $this->friendRequest->id,
            'sender_id' => $this->friendRequest->sender_id,
            'sender_name' => $this->friendRequest->sender->name ?? 'Someone',
            'message' => 'sent you a friend request',
        ];
    }
}
