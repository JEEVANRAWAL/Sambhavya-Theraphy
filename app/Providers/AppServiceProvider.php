<?php

namespace App\Providers;

use App\Models\Department;
use App\Models\EmailConfiguration;
use App\Models\Notice;
use App\Models\Organization;
use App\Models\Publication;
use App\Models\Resource_Category;
use App\Models\Team;
use App\Models\Theraphy_type;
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
                'global_publications' => Publication::all()->toArray(),
                'global_departments' => Department::all()->toArray(),
                'global_resourceCategories' => Resource_Category::all()->toArray(),
                'global_organization' => Organization::all()->toArray(),
                'global_teams' => Team::take(4)->get()->toArray(),
                'global_notice' => Notice::where('status', 1)->orderBy('id', 'desc')->first(),
                'global_theraphyTypes' => Theraphy_type::where('status', 1)->get()->toArray(),
                ]);
        });
        
        // $smtp = EmailConfiguration::first();

        // config([
        //     'mail.mailers.smtp.username' => $smtp->username,
        //     'mail.mailers.smtp.password' => $smtp->password,
        //     'mail.from.address' => $smtp->email,
        // ]);
    }
}
