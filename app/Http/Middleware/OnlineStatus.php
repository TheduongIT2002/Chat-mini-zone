<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Redis;

class OnlineStatus
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();

        return $next($request);
    }
}
