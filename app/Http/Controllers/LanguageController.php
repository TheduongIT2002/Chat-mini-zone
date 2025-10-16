<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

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

        if (!in_array($locale, haystack: ['en', 'vn'])) {
            $locale = 'vn';
        }

        Session::put('locale', $locale);

        return redirect()->back();
    }
}

