<?php

namespace App\Providers;

use App\Models\Department;
use App\Models\Organization;
use App\Models\Publication;
use App\Models\Resource_Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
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
        View::composer('*', function ($view){
            $view->with([
                'publications' => Cache::remember('publications', 3600, fn() => Publication::all()->toArray()),
                'departments' => Cache::remember('departments', 3600, fn() => Department::all()->toArray()),
                'resourceCategories' => Cache::remember('resourceCategories', 3600, fn() => Resource_Category::all()->toArray()),
                'organization' => Cache::remember('organization', 3600, fn() => Organization::all()->toArray()),
                ]);
        });
    }
}
