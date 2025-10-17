<?php

namespace Modularavel\FriendsRequest\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Modularavel\FriendsRequest\Models\FriendRequest;

class FriendRequestAccepted extends Notification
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
        $receiverName = $this->friendRequest->receiver->name ?? 'Someone';

        return (new MailMessage)
            ->subject('Friend Request Accepted')
            ->greeting("Hello {$notifiable->name}!")
            ->line("{$receiverName} has accepted your friend request.")
            ->action('View Friends', url('/friends'))
            ->line('You are now friends!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'friend_request_id' => $this->friendRequest->id,
            'receiver_id' => $this->friendRequest->receiver_id,
            'receiver_name' => $this->friendRequest->receiver->name ?? 'Someone',
            'message' => 'accepted your friend request',
        ];
    }
}
