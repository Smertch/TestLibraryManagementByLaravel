<?php

namespace App\Providers;

use App\Models\Author;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        view()->composer('books._modal', function ($view) {
            try {
                $authors = Author::orderBy('last_name')->get();
            } catch (\Throwable $e) {
                $authors = collect();
            }
            $view->with('authors', $authors);
        });
    }
}
