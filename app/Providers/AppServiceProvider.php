<?php

namespace App\Providers;

use App\Models\Emprendimiento;
use App\Observers\EmprendimientoObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Emprendimiento::observe(EmprendimientoObserver::class);
    }
}
