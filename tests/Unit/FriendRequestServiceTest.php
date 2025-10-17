<?php

use Illuminate\Support\Facades\Notification;
use Modularavel\FriendsRequest\Models\FriendRequest;
use Modularavel\FriendsRequest\Notifications\FriendRequestAccepted;
use Modularavel\FriendsRequest\Notifications\FriendRequestReceived;
use Modularavel\FriendsRequest\Notifications\FriendRequestRejected;
use Modularavel\FriendsRequest\Services\FriendRequestService;
use Modularavel\FriendsRequest\Tests\User;

beforeEach(function () {
    $this->service = new FriendRequestService();
    $this->sender = User::create(['name' => 'John Doe', 'email' => 'john@example.com']);
    $this->receiver = User::create(['name' => 'Jane Smith', 'email' => 'jane@example.com']);
});

it('can send a friend request', function () {
    Notification::fake();

    $friendRequest = $this->service->sendFriendRequest($this->sender, $this->receiver);

    expect($friendRequest)->toBeInstanceOf(FriendRequest::class)
        ->and($friendRequest->sender_id)->toBe($this->sender->id)
        ->and($friendRequest->receiver_id)->toBe($this->receiver->id)
        ->and($friendRequest->status)->toBe('pending');

    Notification::assertSentTo($this->receiver, FriendRequestReceived::class);
});

it('cannot send friend request to yourself', function () {
    $this->service->sendFriendRequest($this->sender, $this->sender);
})->throws(InvalidArgumentException::class, 'Cannot send friend request to yourself');

it('cannot send duplicate friend request', function () {
    $this->service->sendFriendRequest($this->sender, $this->receiver);

    $this->service->sendFriendRequest($this->sender, $this->receiver);
})->throws(InvalidArgumentException::class, 'Friend request already exists');

it('cannot send friend request if already friends', function () {
    $friendRequest = $this->service->sendFriendRequest($this->sender, $this->receiver);
    $this->service->acceptFriendRequest($friendRequest);

    $this->service->sendFriendRequest($this->sender, $this->receiver);
})->throws(InvalidArgumentException::class, 'You are already friends');

it('can accept a friend request', function () {
    Notification::fake();

    $friendRequest = $this->service->sendFriendRequest($this->sender, $this->receiver);
    $this->service->acceptFriendRequest($friendRequest);

    expect($friendRequest->fresh()->status)->toBe('accepted');

    Notification::assertSentTo($this->sender, FriendRequestAccepted::class);
});

it('cannot accept non-pending friend request', function () {
    $friendRequest = $this->service->sendFriendRequest($this->sender, $this->receiver);
    $this->service->acceptFriendRequest($friendRequest);

    $this->service->acceptFriendRequest($friendRequest);
})->throws(InvalidArgumentException::class, 'Only pending friend requests can be accepted');

it('can reject a friend request', function () {
    Notification::fake();

    $friendRequest = $this->service->sendFriendRequest($this->sender, $this->receiver);
    $this->service->rejectFriendRequest($friendRequest);

    expect($friendRequest->fresh()->status)->toBe('rejected');

    Notification::assertSentTo($this->sender, FriendRequestRejected::class);
});

it('cannot reject non-pending friend request', function () {
    $friendRequest = $this->service->sendFriendRequest($this->sender, $this->receiver);
    $this->service->rejectFriendRequest($friendRequest);

    $this->service->rejectFriendRequest($friendRequest);
})->throws(InvalidArgumentException::class, 'Only pending friend requests can be rejected');

it('can remove a friend', function () {
    $friendRequest = $this->service->sendFriendRequest($this->sender, $this->receiver);
    $this->service->acceptFriendRequest($friendRequest);

    $this->service->removeFriend($this->sender, $this->receiver);

    expect(FriendRequest::find($friendRequest->id))->toBeNull();
});

it('cannot remove non-existent friend', function () {
    $this->service->removeFriend($this->sender, $this->receiver);
})->throws(InvalidArgumentException::class, 'Friend relationship not found');

it('can get list of friends', function () {
    $friend1 = User::create(['name' => 'Friend 1', 'email' => 'friend1@example.com']);
    $friend2 = User::create(['name' => 'Friend 2', 'email' => 'friend2@example.com']);

    $request1 = $this->service->sendFriendRequest($this->sender, $friend1);
    $this->service->acceptFriendRequest($request1);

    $request2 = $this->service->sendFriendRequest($friend2, $this->sender);
    $this->service->acceptFriendRequest($request2);

    $friends = $this->service->getFriends($this->sender);

    expect($friends)->toHaveCount(2)
        ->and($friends->pluck('id')->toArray())->toContain($friend1->id, $friend2->id);
});

it('can get pending received requests', function () {
    $sender1 = User::create(['name' => 'Sender 1', 'email' => 'sender1@example.com']);
    $sender2 = User::create(['name' => 'Sender 2', 'email' => 'sender2@example.com']);

    $this->service->sendFriendRequest($sender1, $this->receiver);
    $this->service->sendFriendRequest($sender2, $this->receiver);

    $pendingRequests = $this->service->getPendingReceivedRequests($this->receiver);

    expect($pendingRequests)->toHaveCount(2);
});

it('can get pending sent requests', function () {
    $receiver1 = User::create(['name' => 'Receiver 1', 'email' => 'receiver1@example.com']);
    $receiver2 = User::create(['name' => 'Receiver 2', 'email' => 'receiver2@example.com']);

    $this->service->sendFriendRequest($this->sender, $receiver1);
    $this->service->sendFriendRequest($this->sender, $receiver2);

    $pendingRequests = $this->service->getPendingSentRequests($this->sender);

    expect($pendingRequests)->toHaveCount(2);
});

it('can check if users are friends', function () {
    $friendRequest = $this->service->sendFriendRequest($this->sender, $this->receiver);

    expect($this->service->areFriends($this->sender, $this->receiver))->toBeFalse();

    $this->service->acceptFriendRequest($friendRequest);

    expect($this->service->areFriends($this->sender, $this->receiver))->toBeTrue();
});

it('checks friendship in both directions', function () {
    $friendRequest = $this->service->sendFriendRequest($this->sender, $this->receiver);
    $this->service->acceptFriendRequest($friendRequest);

    expect($this->service->areFriends($this->sender, $this->receiver))->toBeTrue()
        ->and($this->service->areFriends($this->receiver, $this->sender))->toBeTrue();
});
