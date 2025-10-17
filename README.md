# Friends Request Package for Laravel Livewire

A comprehensive Laravel package for managing friend requests between users with email notifications and Livewire components.

## Features

- Send friend requests to other users
- Accept or reject friend requests
- Remove friends from your friends list
- Email notifications for:
  - New friend request received
  - Friend request accepted
  - Friend request rejected
- Database notifications support
- Pre-built Livewire components
- Comprehensive Pest test suite

## Installation

Install the package via Composer:

```bash
composer require modularavel/friends-request
```

Publish and run the migrations:

```bash
php artisan vendor:publish --tag="friends-request-migrations"
php artisan migrate
```

Optionally, you can publish the views:

```bash
php artisan vendor:publish --tag="friends-request-views"
```

## Usage

### Service Layer

The package provides a `FriendRequestService` for managing friend requests:

```php
use Modularavel\FriendsRequest\Services\FriendRequestService;

$service = app(FriendRequestService::class);

// Send a friend request
$friendRequest = $service->sendFriendRequest($sender, $receiver);

// Accept a friend request
$service->acceptFriendRequest($friendRequest);

// Reject a friend request
$service->rejectFriendRequest($friendRequest);

// Remove a friend
$service->removeFriend($user, $friend);

// Get all friends
$friends = $service->getFriends($user);

// Get pending received requests
$pendingRequests = $service->getPendingReceivedRequests($user);

// Get pending sent requests
$sentRequests = $service->getPendingSentRequests($user);

// Check if users are friends
$areFriends = $service->areFriends($user1, $user2);
```

### Livewire Components

The package includes three pre-built Livewire components:

#### Send Friend Request

```blade
<livewire:send-friend-request :user="$user" />
```

#### Friend Requests List

Display and manage pending friend requests:

```blade
<livewire:friend-requests-list />
```

#### Friends List

Display and manage your friends:

```blade
<livewire:friends-list />
```

### Events

The Livewire components dispatch the following events:

- `friend-request-sent` - When a friend request is sent
- `friend-request-accepted` - When a friend request is accepted
- `friend-request-rejected` - When a friend request is rejected
- `friend-removed` - When a friend is removed

You can listen to these events in your other Livewire components:

```php
protected $listeners = ['friend-request-sent' => 'refreshComponent'];
```

### Email Notifications

The package automatically sends email notifications for:

1. **Friend Request Received** - Sent to the receiver when a friend request is created
2. **Friend Request Accepted** - Sent to the sender when their request is accepted
3. **Friend Request Rejected** - Sent to the sender when their request is rejected

All notifications also store data in the database notifications table.

To use database notifications, ensure your User model uses the `Notifiable` trait:

```php
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
}
```

## Testing

The package includes comprehensive Pest tests:

```bash
composer test
```

Tests cover:
- Sending friend requests
- Accepting and rejecting requests
- Removing friends
- Getting friends lists
- Checking friendship status
- Email notifications
- Model relationships and methods

## Database Structure

The package creates a `friend_requests` table with the following structure:

- `id` - Primary key
- `sender_id` - Foreign key to users table
- `receiver_id` - Foreign key to users table
- `status` - Enum: pending, accepted, rejected
- `created_at` - Timestamp
- `updated_at` - Timestamp

Unique constraint on `sender_id` and `receiver_id` prevents duplicate requests.

## Configuration

The package uses your application's User model defined in `config/auth.php`:

```php
'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],
],
```

## Customization

### Customizing Views

Publish the views and modify them as needed:

```bash
php artisan vendor:publish --tag="friends-request-views"
```

Views will be published to `resources/views/vendor/friends-request/`.

### Customizing Notifications

You can customize the notification messages by extending the notification classes and overriding the `toMail` and `toArray` methods.

## Requirements

- PHP 8.1 or higher
- Laravel 10.x or 11.x
- Livewire 3.x

## License

MIT

## Credits

- Modularavel Team

## Support

For issues and feature requests, please use the GitHub issue tracker.
