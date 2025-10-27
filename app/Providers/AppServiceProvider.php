<?php

namespace App\Providers;

use App\Repositories\Categories\CategoryRepository;
use App\Repositories\Categories\CategoryRepositoryInterface;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Products\ProductRepositoryInterface;
use App\Repositories\Products\ProductRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            ProductRepositoryInterface::class,
            ProductRepository::class
        );
         $this->app->bind(
        CategoryRepositoryInterface::class,
        CategoryRepository::class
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
