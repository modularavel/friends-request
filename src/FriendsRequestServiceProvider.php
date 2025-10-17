<?php

namespace Modularavel\FriendsRequest;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Modularavel\FriendsRequest\Livewire\FriendRequestsList;
use Modularavel\FriendsRequest\Livewire\FriendsList;
use Modularavel\FriendsRequest\Livewire\SendFriendRequest;
use Modularavel\FriendsRequest\Services\FriendRequestService;

class FriendsRequestServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'friends-request');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../database/migrations' => database_path('migrations'),
            ], 'friends-request-migrations');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/friends-request'),
            ], 'friends-request-views');
        }

        Livewire::component('send-friend-request', SendFriendRequest::class);
        Livewire::component('friend-requests-list', FriendRequestsList::class);
        Livewire::component('friends-list', FriendsList::class);
    }

    public function register(): void
    {
        $this->app->singleton(FriendRequestService::class, function ($app) {
            return new FriendRequestService();
        });
    }
}
