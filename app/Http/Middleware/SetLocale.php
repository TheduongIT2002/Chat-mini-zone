<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Kiểm tra locale từ session
        if (Session::has('locale')) {
            $locale = Session::get('locale');
        } else {
            // Nếu chưa có trong session, sử dụng locale mặc định từ config
            $locale = config('app.locale', 'vn');
            Session::put('locale', $locale);
        }

        // Đảm bảo locale hợp lệ (chỉ cho phép 'en' hoặc 'vn')
        if (!in_array($locale, ['en', 'vn'])) {
            $locale = 'vn';
            Session::put('locale', $locale);
        }

        // Set locale cho ứng dụng
        App::setLocale($locale);

        return $next($request);
    }
}

