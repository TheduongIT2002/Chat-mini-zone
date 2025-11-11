<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    /**
     * Chuyển đổi ngôn ngữ
     *
     * @param Request $request
     * @param string $locale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function switch(Request $request, $locale)
    {

        if (!in_array($locale, haystack: ['en', 'vi'])) {
            $locale = 'vi';
        }

        Session::put('locale', $locale);

        return redirect()->back();
    }

    /**
     * Lấy translations cho JavaScript (có cache)
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getTranslations()
    {
        $locale = session('locale', 'en');
        
        // Cache translations trong 24 giờ cho mỗi locale
        $translations = Cache::remember("translations.{$locale}", 86400, function () use ($locale) {
            // Set locale để load đúng file lang
            App::setLocale($locale === 'vi' ? 'vi' : 'en');
            
            return [
                'time_just_now' => __('body.time_just_now'),
                'time_seconds_ago' => __('body.time_seconds_ago'),
                'time_minute_ago' => __('body.time_minute_ago'),
                'time_minutes_ago' => __('body.time_minutes_ago'),
                'time_hour_ago' => __('body.time_hour_ago'),
                'time_hours_ago' => __('body.time_hours_ago'),
                'time_day_ago' => __('body.time_day_ago'),
                'time_days_ago' => __('body.time_days_ago'),
                'time_week_ago' => __('body.time_week_ago'),
                'time_weeks_ago' => __('body.time_weeks_ago'),
            ];
        });

        return response()->json($translations)
            ->header('Cache-Control', 'public, max-age=3600'); // Cache trên browser 1 giờ
    }
}

