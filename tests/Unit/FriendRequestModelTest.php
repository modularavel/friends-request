<?php

use Modularavel\FriendsRequest\Models\FriendRequest;
use Modularavel\FriendsRequest\Tests\User;

beforeEach(function () {
    $this->sender = User::create(['name' => 'John Doe', 'email' => 'john@example.com']);
    $this->receiver = User::create(['name' => 'Jane Smith', 'email' => 'jane@example.com']);
});

it('can create a friend request', function () {
    $friendRequest = FriendRequest::create([
        'sender_id' => $this->sender->id,
        'receiver_id' => $this->receiver->id,
        'status' => 'pending',
    ]);

    expect($friendRequest)->toBeInstanceOf(FriendRequest::class)
        ->and($friendRequest->sender_id)->toBe($this->sender->id)
        ->and($friendRequest->receiver_id)->toBe($this->receiver->id)
        ->and($friendRequest->status)->toBe('pending');
});

it('has sender relationship', function () {
    $friendRequest = FriendRequest::create([
        'sender_id' => $this->sender->id,
        'receiver_id' => $this->receiver->id,
        'status' => 'pending',
    ]);

    expect($friendRequest->sender)->toBeInstanceOf(User::class)
        ->and($friendRequest->sender->id)->toBe($this->sender->id);
});

it('has receiver relationship', function () {
    $friendRequest = FriendRequest::create([
        'sender_id' => $this->sender->id,
        'receiver_id' => $this->receiver->id,
        'status' => 'pending',
    ]);

    expect($friendRequest->receiver)->toBeInstanceOf(User::class)
        ->and($friendRequest->receiver->id)->toBe($this->receiver->id);
});

it('can check if pending', function () {
    $friendRequest = FriendRequest::create([
        'sender_id' => $this->sender->id,
        'receiver_id' => $this->receiver->id,
        'status' => 'pending',
    ]);

    expect($friendRequest->isPending())->toBeTrue()
        ->and($friendRequest->isAccepted())->toBeFalse()
        ->and($friendRequest->isRejected())->toBeFalse();
});

it('can check if accepted', function () {
    $friendRequest = FriendRequest::create([
        'sender_id' => $this->sender->id,
        'receiver_id' => $this->receiver->id,
        'status' => 'accepted',
    ]);

    expect($friendRequest->isAccepted())->toBeTrue()
        ->and($friendRequest->isPending())->toBeFalse()
        ->and($friendRequest->isRejected())->toBeFalse();
});

it('can check if rejected', function () {
    $friendRequest = FriendRequest::create([
        'sender_id' => $this->sender->id,
        'receiver_id' => $this->receiver->id,
        'status' => 'rejected',
    ]);

    expect($friendRequest->isRejected())->toBeTrue()
        ->and($friendRequest->isPending())->toBeFalse()
        ->and($friendRequest->isAccepted())->toBeFalse();
});

it('can accept friend request', function () {
    $friendRequest = FriendRequest::create([
        'sender_id' => $this->sender->id,
        'receiver_id' => $this->receiver->id,
        'status' => 'pending',
    ]);

    $friendRequest->accept();

    expect($friendRequest->fresh()->status)->toBe('accepted');
});

it('can reject friend request', function () {
    $friendRequest = FriendRequest::create([
        'sender_id' => $this->sender->id,
        'receiver_id' => $this->receiver->id,
        'status' => 'pending',
    ]);

    $friendRequest->reject();

    expect($friendRequest->fresh()->status)->toBe('rejected');
});
