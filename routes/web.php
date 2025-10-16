<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\UserStatusController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\LanguageController;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/clear-cache', function () {
    Artisan::call('config:cache');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');

    die('clear!!!');
});

Route::post('/broadcasting/auth', function () {
    return Auth::check();
});

// Language switching route
Route::get('language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

Route::get('logout', [AuthController::class, 'logout'])->name('logout');
Route::group(['as' => 'auth.', 'middleware' => 'guest'], function (Router $router) {

    $router->get('/', [AuthController::class, 'Login'])->name('login');
    $router->post('check/login', [AuthController::class, 'checkLogin'])->name('check-login');
    /* end login */

    $router->get('register', [AuthController::class, 'Register'])->name('register');
    $router->post('handle/register', [AuthController::class, 'handleRegister'])->name('handle-register');
    /* end register*/

    $router->get('login/google', [AuthController::class, 'loginGoogle'])->name('login-google');
    $router->get('auth/google/callback', [AuthController::class, 'loginGoogleCallback'])->name('login-google-callback');
    /* end login google */

    $router->get('forgot/password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
    $router->post('send/email/forgot/password', [AuthController::class, 'sendMailForgotPassword'])->name('send-mail-forgot-pass');
    $router->get('code', [AuthController::class, 'formCode'])->name('form-code');
    $router->post('check/code', [AuthController::class, 'checkCode'])->name('check-code');

    $router->get('reset/password', [AuthController::class, 'resetPass'])->name('reset-password');
    $router->post('reset/password', [AuthController::class, 'handleResetPass'])->name('handle-reset-pass');
    /* end forgot pass */
});
/* end auth */

Route::group(['prefix' => 'users', 'as' => 'users.', 'middleware' => 'auth'], function (Router $router) {
    $router->get('profile', [UserController::class, 'profile'])->name('profile');
    $router->post('update/profile', [UserController::class, 'updateProfile'])->name('update-profile');
    $router->post('change/password', [UserController::class, 'changePassword'])->name('change-password');
    $router->get('chat', [UserController::class, 'chat'])->name('chat');
    $router->get('chat/{userId}', [UserController::class, 'loadChat'])->name('load-chat');
});

Route::group(['as' => 'chat.', 'middleware' => 'auth'], function (Router $router) {
    $router->post('/send-message', [MessageController::class, 'store'])->name('message');
});
