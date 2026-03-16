<?php

namespace App\Providers;

use App\Domains\Post\Repositories\Contracts\PostRepositoryInterface;
use App\Domains\Post\Repositories\PostRepositoryMVC;
use App\Domains\Post\Repositories\PostRepositoryAPI;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            PostRepositoryInterface::class,
            PostRepositoryMVC::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
