<?php

namespace App\Providers;


use App\Events\MessageSent;
use App\Events\CommentAdded;
use App\Listeners\BroadcastUserLoginNotification;
use App\Listeners\CreateCommentNotification;
use App\Listeners\CreateMessageNotification;
use App\Listeners\UpdateUserOfflineStatus;
use App\Listeners\UpdateUserOnlineStatus;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],

        Login::class => [
            UpdateUserOnlineStatus::class,
        ],

        Logout::class => [
            UpdateUserOfflineStatus::class
        ],

        // Notification Events
        MessageSent::class => [
            CreateMessageNotification::class,
        ],

        CommentAdded::class => [
            CreateCommentNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
