<?php

namespace App\Providers;

use App\Repositories\BookRepository;
use App\Repositories\InMemoryBookRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BookRepository::class, InMemoryBookRepository::class);
    }

    public function boot(): void
    {
        //
    }
}