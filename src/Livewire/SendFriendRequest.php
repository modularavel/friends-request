<?php

namespace Modularavel\FriendsRequest\Livewire;

use Illuminate\Database\Eloquent\Model;
use Livewire\Component;
use Modularavel\FriendsRequest\Services\FriendRequestService;

class SendFriendRequest extends Component
{
    public Model $user;
    public bool $requestSent = false;
    public ?string $errorMessage = null;

    protected FriendRequestService $friendRequestService;

    public function boot(FriendRequestService $friendRequestService): void
    {
        $this->friendRequestService = $friendRequestService;
    }

    public function sendRequest(): void
    {
        $this->errorMessage = null;
        $this->requestSent = false;

        try {
            $this->friendRequestService->sendFriendRequest(auth()->user(), $this->user);
            $this->requestSent = true;
            $this->dispatch('friend-request-sent');
        } catch (\InvalidArgumentException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render()
    {
        return view('friends-request::livewire.send-friend-request');
    }
}
