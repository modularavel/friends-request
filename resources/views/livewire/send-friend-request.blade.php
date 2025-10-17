<div>
    @if($errorMessage)
        <div class="alert alert-danger">
            {{ $errorMessage }}
        </div>
    @endif

    @if($requestSent)
        <div class="alert alert-success">
            Friend request sent successfully!
        </div>
    @else
        <button wire:click="sendRequest" class="btn btn-primary">
            Send Friend Request
        </button>
    @endif
</div>
