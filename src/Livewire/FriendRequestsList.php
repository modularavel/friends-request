<?php

namespace Modularavel\FriendsRequest\Livewire;

use Livewire\Component;
use Modularavel\FriendsRequest\Services\FriendRequestService;

class FriendRequestsList extends Component
{
    public $pendingRequests;
    public ?string $successMessage = null;
    public ?string $errorMessage = null;

    protected FriendRequestService $friendRequestService;

    public function boot(FriendRequestService $friendRequestService): void
    {
        $this->friendRequestService = $friendRequestService;
    }

    public function mount(): void
    {
        $this->loadPendingRequests();
    }

    public function loadPendingRequests(): void
    {
        $this->pendingRequests = $this->friendRequestService
            ->getPendingReceivedRequests(auth()->user());
    }

    public function acceptRequest(int $requestId): void
    {
        $this->successMessage = null;
        $this->errorMessage = null;

        try {
            $friendRequest = $this->pendingRequests->firstWhere('id', $requestId);

            if ($friendRequest) {
                $this->friendRequestService->acceptFriendRequest($friendRequest);
                $this->successMessage = 'Friend request accepted!';
                $this->loadPendingRequests();
                $this->dispatch('friend-request-accepted');
            }
        } catch (\InvalidArgumentException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function rejectRequest(int $requestId): void
    {
        $this->successMessage = null;
        $this->errorMessage = null;

        try {
            $friendRequest = $this->pendingRequests->firstWhere('id', $requestId);

            if ($friendRequest) {
                $this->friendRequestService->rejectFriendRequest($friendRequest);
                $this->successMessage = 'Friend request rejected.';
                $this->loadPendingRequests();
                $this->dispatch('friend-request-rejected');
            }
        } catch (\InvalidArgumentException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render()
    {
        return view('friends-request::livewire.friend-requests-list');
    }
}
