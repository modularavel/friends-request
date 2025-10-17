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

    @if($friends->isEmpty())
        <p>You don't have any friends yet.</p>
    @else
        <div class="list-group">
            @foreach($friends as $friend)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <strong>{{ $friend->name }}</strong>
                    <button wire:click="removeFriend({{ $friend->id }})"
                            wire:confirm="Are you sure you want to remove this friend?"
                            class="btn btn-danger btn-sm">
                        Remove
                    </button>
                </div>
            @endforeach
        </div>
    @endif
</div>
