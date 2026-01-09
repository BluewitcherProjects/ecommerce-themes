<?php

declare(strict_types=1);

namespace Themes\Starter;

use Illuminate\Support\ServiceProvider;

class StarterThemeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'theme');
    }
}
