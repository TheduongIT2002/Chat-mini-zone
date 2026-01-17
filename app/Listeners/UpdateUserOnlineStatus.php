<?php

namespace App\Listeners;

use App\Events\UserOnlineStatusChanged;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UpdateUserOnlineStatus
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $user = $event->user;
        $user->update([
            'is_online' => true,
            'last_active_at' => now(),
        ]);

        // Broadcast cho tất cả users (không dùng toOthers)
        // broadcast(new UserOnlineStatusChanged($user));
    }
}
