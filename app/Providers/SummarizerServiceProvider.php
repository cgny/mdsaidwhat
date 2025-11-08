<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class SummarizerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Services\Contracts\NoteSummarizer::class,
            \App\Services\OpenAiNoteSummarizer::class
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
