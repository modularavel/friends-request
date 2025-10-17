<?php

namespace Modularavel\FriendsRequest\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Notification;
use Modularavel\FriendsRequest\Models\FriendRequest;
use Modularavel\FriendsRequest\Notifications\FriendRequestAccepted;
use Modularavel\FriendsRequest\Notifications\FriendRequestReceived;
use Modularavel\FriendsRequest\Notifications\FriendRequestRejected;

class FriendRequestService
{
    public function sendFriendRequest(Model $sender, Model $receiver): FriendRequest
    {
        if ($sender->id === $receiver->id) {
            throw new \InvalidArgumentException('Cannot send friend request to yourself');
        }

        $existingRequest = FriendRequest::where(function ($query) use ($sender, $receiver) {
            $query->where('sender_id', $sender->id)
                  ->where('receiver_id', $receiver->id);
        })->orWhere(function ($query) use ($sender, $receiver) {
            $query->where('sender_id', $receiver->id)
                  ->where('receiver_id', $sender->id);
        })->first();

        if ($existingRequest) {
            if ($existingRequest->status === 'pending') {
                throw new \InvalidArgumentException('Friend request already exists');
            }
            if ($existingRequest->status === 'accepted') {
                throw new \InvalidArgumentException('You are already friends');
            }
        }

        $friendRequest = FriendRequest::create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'status' => 'pending',
        ]);

        Notification::send($receiver, new FriendRequestReceived($friendRequest));

        return $friendRequest;
    }

    public function acceptFriendRequest(FriendRequest $friendRequest): void
    {
        if (!$friendRequest->isPending()) {
            throw new \InvalidArgumentException('Only pending friend requests can be accepted');
        }

        $friendRequest->accept();

        Notification::send($friendRequest->sender, new FriendRequestAccepted($friendRequest));
    }

    public function rejectFriendRequest(FriendRequest $friendRequest): void
    {
        if (!$friendRequest->isPending()) {
            throw new \InvalidArgumentException('Only pending friend requests can be rejected');
        }

        $friendRequest->reject();

        Notification::send($friendRequest->sender, new FriendRequestRejected($friendRequest));
    }

    public function removeFriend(Model $user, Model $friend): void
    {
        $friendRequest = FriendRequest::where(function ($query) use ($user, $friend) {
            $query->where('sender_id', $user->id)
                  ->where('receiver_id', $friend->id);
        })->orWhere(function ($query) use ($user, $friend) {
            $query->where('sender_id', $friend->id)
                  ->where('receiver_id', $user->id);
        })->where('status', 'accepted')
          ->first();

        if (!$friendRequest) {
            throw new \InvalidArgumentException('Friend relationship not found');
        }

        $friendRequest->delete();
    }

    public function getFriends(Model $user)
    {
        $userModel = config('auth.providers.users.model');

        return $userModel::whereIn('id', function ($query) use ($user) {
            $query->select('receiver_id')
                  ->from('friend_requests')
                  ->where('sender_id', $user->id)
                  ->where('status', 'accepted');
        })->orWhereIn('id', function ($query) use ($user) {
            $query->select('sender_id')
                  ->from('friend_requests')
                  ->where('receiver_id', $user->id)
                  ->where('status', 'accepted');
        })->get();
    }

    public function getPendingReceivedRequests(Model $user)
    {
        return FriendRequest::where('receiver_id', $user->id)
            ->where('status', 'pending')
            ->with('sender')
            ->get();
    }

    public function getPendingSentRequests(Model $user)
    {
        return FriendRequest::where('sender_id', $user->id)
            ->where('status', 'pending')
            ->with('receiver')
            ->get();
    }

    public function areFriends(Model $user1, Model $user2): bool
    {
        return FriendRequest::where(function ($query) use ($user1, $user2) {
        	$query->where(function ($query) use ($user1, $user2) {
		    $query->where('sender_id', $user1->id)
		          ->where('receiver_id', $user2->id);
		})->orWhere(function ($query) use ($user1, $user2) {
		    $query->where('sender_id', $user2->id)
		          ->where('receiver_id', $user1->id);
		});
        })->where('status', 'accepted')->exists();
    }
}
