<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\UserStatusController;
use App\Http\Controllers\FirebaseController;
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

// Language routes
Route::get('language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');
Route::get('translations', [LanguageController::class, 'getTranslations'])->name('translations');

Route::get('logout', [AuthController::class, 'logout'])->name('logout');
Route::group(['prefix' => 'auth', 'as' => 'auth.', 'middleware' => 'guest'], function (Router $router) {

    $router->get('/', [AuthController::class, 'Login'])->name('login');
    $router->post('check/login', [AuthController::class, 'checkLogin'])->name('check-login');
    /* end login */

    $router->get('register', [AuthController::class, 'Register'])->name('register');
    $router->post('handle/register', [AuthController::class, 'handleRegister'])->name('handle-register');
    /* end register*/

    $router->get('login/google', [AuthController::class, 'loginGoogle'])->name('login-google');
    $router->get('google/callback', [AuthController::class, 'loginGoogleCallback'])->name('login-google-callback');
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

// Home page - redirect to newsfeed
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('posts.newsfeed');
    }
    return redirect()->route('auth.login');
})->name('home');

// Legacy /home route - redirect to newsfeed
Route::get('/home', function () {
    return redirect()->route('posts.newsfeed');
})->middleware('auth');

Route::group(['prefix' => 'users', 'as' => 'users.', 'middleware' => 'auth'], function (Router $router) {
    $router->get('profile', [UserController::class, 'profile'])->name('profile');
    $router->post('update/profile', [UserController::class, 'updateProfile'])->name('update-profile');
    $router->post('change/password', [UserController::class, 'changePassword'])->name('change-password');
    $router->post('update/banner', [UserController::class, 'updateBanner'])->name('update-banner');
    
    // Chat
    $router->get('chat', [UserController::class, 'chat'])->name('chat');
    $router->get('chat/{userId}', [UserController::class, 'loadChat'])->name('load-chat');
    $router->post('update-activity', [UserController::class, 'updateActivity'])->name('update-activity');
    
    // Search
    $router->get('search', [UserController::class, 'search'])->name('search');
    
    // Notifications
    $router->get('notifications', [UserController::class, 'notifications'])->name('notifications');
    
    // AI Avatar Generator Routes
    $router->post('ai-avatar/generate', [\App\Http\Controllers\AiAvatarController::class, 'generate'])->name('ai-avatar.generate');
    $router->post('ai-avatar/set-avatar', [\App\Http\Controllers\AiAvatarController::class, 'setAsAvatar'])->name('ai-avatar.set');
    $router->get('ai-avatar/history', [\App\Http\Controllers\AiAvatarController::class, 'history'])->name('ai-avatar.history');
    $router->delete('ai-avatar/delete', [\App\Http\Controllers\AiAvatarController::class, 'delete'])->name('ai-avatar.delete');
    $router->get('ai-avatar/styles', [\App\Http\Controllers\AiAvatarController::class, 'getStyles'])->name('ai-avatar.styles');
    $router->get('ai-avatar/download/{avatarId}', [\App\Http\Controllers\AiAvatarController::class, 'download'])->name('ai-avatar.download');
});

// Post Routes - Web Views
Route::group(['prefix' => 'posts', 'as' => 'posts.', 'middleware' => 'auth'], function (Router $router) {
    // Page view
    $router->get('/newsfeed', [\App\Http\Controllers\PostController::class, 'index'])->name('newsfeed');
    
    // API endpoints (AJAX calls)
    $router->get('/feed', [\App\Http\Controllers\PostController::class, 'getFeed'])->name('feed');
    $router->get('/user/{userId}', [\App\Http\Controllers\PostController::class, 'getUserPosts'])->name('user');
    $router->get('/{postId}', [\App\Http\Controllers\PostController::class, 'show'])->name('show');
    $router->post('/', [\App\Http\Controllers\PostController::class, 'store'])->name('store');
    $router->put('/{postId}', [\App\Http\Controllers\PostController::class, 'update'])->name('update');
    $router->delete('/{postId}', [\App\Http\Controllers\PostController::class, 'destroy'])->name('destroy');
    
    // Like
    $router->post('/{postId}/like', [\App\Http\Controllers\PostController::class, 'toggleLike'])->name('like');
    
    // Comments
    $router->post('/{postId}/comments', [\App\Http\Controllers\PostController::class, 'addComment'])->name('comment');
    $router->delete('/comments/{commentId}', [\App\Http\Controllers\PostController::class, 'deleteComment'])->name('comment.delete');
    
    // Share
    $router->post('/{postId}/share', [\App\Http\Controllers\PostController::class, 'sharePost'])->name('share');
});

// Firebase (Realtime Database) helpers for frontend SDK auth/config
Route::group(['prefix' => 'firebase', 'as' => 'firebase.', 'middleware' => 'auth'], function (Router $router) {
    $router->get('config', [FirebaseController::class, 'getConfig'])->name('config');
    $router->get('token', [FirebaseController::class, 'getCustomToken'])->name('token');
});

Route::group(['as' => 'chat.', 'middleware' => 'auth'], function (Router $router) {
    $router->post('/send-message', [MessageController::class, 'store'])->name('message');
});

// Notification Routes
Route::group(['prefix' => 'notifications', 'as' => 'notifications.', 'middleware' => 'auth'], function (Router $router) {
    $router->get('/', [\App\Http\Controllers\NotificationController::class, 'index'])->name('index');
    $router->get('/unread-count', [\App\Http\Controllers\NotificationController::class, 'unreadCount'])->name('unread-count');
    $router->post('/{id}/mark-as-read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('mark-as-read');
    $router->post('/mark-all-as-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('mark-all-as-read');
    $router->delete('/{id}', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('destroy');
    $router->delete('/', [\App\Http\Controllers\NotificationController::class, 'destroyAll'])->name('destroy-all');
});