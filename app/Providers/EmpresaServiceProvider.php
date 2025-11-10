<?php

namespace App\Providers;

use App\Models\configurations;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class EmpresaServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $empresa = configurations::first();
            $view->with('empresa', $empresa);
        });
    }
}
