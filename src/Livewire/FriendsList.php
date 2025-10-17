<?php

namespace Modularavel\FriendsRequest\Livewire;

use Livewire\Component;
use Modularavel\FriendsRequest\Services\FriendRequestService;

class FriendsList extends Component
{
    public $friends;
    public ?string $successMessage = null;
    public ?string $errorMessage = null;

    protected FriendRequestService $friendRequestService;

    public function boot(FriendRequestService $friendRequestService): void
    {
        $this->friendRequestService = $friendRequestService;
    }

    public function mount(): void
    {
        $this->loadFriends();
    }

    public function loadFriends(): void
    {
        $this->friends = $this->friendRequestService->getFriends(auth()->user());
    }

    public function removeFriend(int $friendId): void
    {
        $this->successMessage = null;
        $this->errorMessage = null;

        try {
            $friend = $this->friends->firstWhere('id', $friendId);

            if ($friend) {
                $this->friendRequestService->removeFriend(auth()->user(), $friend);
                $this->successMessage = 'Friend removed successfully.';
                $this->loadFriends();
                $this->dispatch('friend-removed');
            }
        } catch (\InvalidArgumentException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render()
    {
        return view('friends-request::livewire.friends-list');
    }
}
