<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Home routes
     */
    public const HOME = '/home';
    public const ADMIN_HOME = '/admin-home';
    public const EMPLOYEE_HOME = '/employee-home';
    public const MANAGER_HOME = '/manager-home';

    /**
     * Namespace (optional in newer Laravel versions)
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * Boot application routes
     */
    public function boot(): void
    {
        parent::boot();
    }

    /**
     * Map all routes
     */
    public function map(): void
    {
        $this->mapWebRoutes();
        $this->mapApiRoutes();
        $this->mapLandingRoutes();
    }

    /**
     * Web routes
     */
    protected function mapWebRoutes(): void
    {
        Route::middleware('web')
            ->namespace($this->namespace)
            ->group(base_path('routes/web.php'));
    }

    /**
     * API routes
     */
    protected function mapApiRoutes(): void
    {
        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->namespace)
            ->group(base_path('routes/api.php'));
    }

    /**
     * Landing routes (custom)
     */
    protected function mapLandingRoutes(): void
    {
        if (file_exists(base_path('routes/landing.php'))) {
            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/landing.php'));
        }
    }
}
