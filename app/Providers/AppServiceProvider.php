<?php

namespace App\Providers;

use App\Models\BecomeMember;
use App\Models\Department;
use App\Models\EmailConfiguration;
use App\Models\HomepageSectionInfo;
use App\Models\Notice;
use App\Models\Organization;
use App\Models\Publication;
use App\Models\Quicklink;
use App\Models\Resource_Category;
use App\Models\ResourceQuickLink;
use App\Models\Team;
use App\Models\Theraphy_type;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        // A Super admin implicitly passes every permission check, so newly
        // added permissions never need to be granted to the role by hand.
        Gate::before(function (User $user, string $ability) {
            return $user->isSuperAdmin() ? true : null;
        });

        View::composer('*', function ($view) {
            // The maintenance page must render even while the database is
            // unavailable or mid-migration, so it never loads shared data.
            if ($view->name() === 'errors::503') {
                return;
            }

            $view->with([
                'global_publications' => Publication::all()->toArray(),
                'global_departments' => Department::all()->toArray(),
                'global_resourceCategories' => Resource_Category::all()->toArray(),
                'global_organization' => Organization::all()->toArray(),
                'global_teams' => Team::take(4)->get()->toArray(),
                'global_notice' => Notice::where('status', 1)->orderBy('id', 'desc')->first(),
                'global_theraphyTypes' => Theraphy_type::where('status', 1)->get()->toArray(),

                'aboutSection_info' => HomepageSectionInfo::where('section_name', 'about_us')->first(),
                'whyChooseUs_info' => HomepageSectionInfo::where('section_name', 'why_choose_us')->first(),
                'whatWeDo_info' => HomepageSectionInfo::where('section_name', 'what_we_do')->first(),
                'howWeWork_info' => HomepageSectionInfo::where('section_name', 'how_we_work')->first(),
                'testimonials_info' => HomepageSectionInfo::where('section_name', 'testimonials')->first(),
                'blogs_info' => HomepageSectionInfo::where('section_name', 'blogs')->first(),
                'consultation_info' => HomepageSectionInfo::where('section_name', 'consultation')->first(),

                'resourceQuick_links' => ResourceQuickLink::all(),
                'quick_links' => Quicklink::where('highlighted', 0)->get(),
                'highlighted_quick_link' => Quicklink::where('highlighted', 1)->first(),
                'become_member_button_info' => BecomeMember::first(),
            ]);
        });

        // Resolved at boot, so it has to survive a database that is not
        // migrated or seeded yet (fresh installs and the test suite), and a
        // password that cannot be decrypted. The .env values are used then.
        $smtp = rescue(fn () => EmailConfiguration::first()?->only(['username', 'password', 'email']), null, false);

        if ($smtp) {
            config([
                'mail.mailers.smtp.username' => $smtp['username'],
                'mail.mailers.smtp.password' => $smtp['password'],
                'mail.from.address' => $smtp['email'],
            ]);
        }
    }
}
