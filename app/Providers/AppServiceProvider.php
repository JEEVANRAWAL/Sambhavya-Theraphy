<?php

namespace App\Providers;

use App\Models\Department;
use App\Models\Organization;
use App\Models\Publication;
use App\Models\Resource_Category;
use App\Models\Team;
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
                'global_publications' => Cache::remember('publications', 3600, fn() => Publication::all()->toArray()),
                'global_departments' => Cache::remember('departments', 3600, fn() => Department::all()->toArray()),
                'global_resourceCategories' => Cache::remember('resourceCategories', 3600, fn() => Resource_Category::all()->toArray()),
                'global_organization' => Cache::remember('organization', 3600, fn() => Organization::all()->toArray()),
                'global_teams' => Cache::remember('teams', 3600, fn() => Team::take(4)->get()->toArray()),
                ]);
        });
    }
}
