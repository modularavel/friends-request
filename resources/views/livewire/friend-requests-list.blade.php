<div>
    @if($successMessage)
        <div class="alert alert-success">
            {{ $successMessage }}
        </div>
    @endif

    @if($errorMessage)
        <div class="alert alert-danger">
            {{ $errorMessage }}
        </div>
    @endif

    @if($pendingRequests->isEmpty())
        <p>No pending friend requests.</p>
    @else
        <div class="list-group">
            @foreach($pendingRequests as $request)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $request->sender->name }}</strong>
                        <small class="text-muted">{{ $request->created_at->diffForHumans() }}</small>
                    </div>
                    <div>
                        <button wire:click="acceptRequest({{ $request->id }})" class="btn btn-success btn-sm">
                            Accept
                        </button>
                        <button wire:click="rejectRequest({{ $request->id }})" class="btn btn-danger btn-sm">
                            Reject
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
