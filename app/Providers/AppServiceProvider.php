<?php

namespace App\Providers;

use App\Repositories\MessageRepository;
use App\Services\MessageService;
use App\Services\FirebaseService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {

       $this->app->singleton(MessageRepository::class, function ($app) {
            return new MessageRepository();
        });
       $this->app->singleton(MessageService::class, function ($app) {
            return new MessageService(
                $app->make(MessageRepository::class),
                firebaseService: $app->make(FirebaseService::class)
            );
        });

    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
