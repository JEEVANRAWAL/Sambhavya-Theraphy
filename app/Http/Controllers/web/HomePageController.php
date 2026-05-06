<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Banner_section;
use App\Models\Blog;
use App\Models\Department;
use App\Models\Hero_section;
use App\Models\HowWeWork_step;
use App\Models\Notice;
use App\Models\Organization;
use App\Models\Publication;
use App\Models\QualifiedTherapy;
use App\Models\Resource_Category;
use App\Models\Service;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\Theraphy_type;
use App\Models\Why_choose_us;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function index()
    {
        $heroSection = Hero_section::all();
        $bannerSection = Banner_section::all();
        $aboutSection = About::all();
        $whyChooseUs = Why_choose_us::all();
        $serviceBlogs = Service::all();
        $howWeWork = HowWeWork_step::all()->sortBy('order');
        $testimonials = Testimonial::all();
        $blogs = Blog::all()->sortByDesc('created_at')->take(4);
        $theraphy_cards = Theraphy_type::where('status', '1')->get();
        $qualifiedTherapist_content = QualifiedTherapy::all();
        $qualifiedTherapists = Team::take(6)->get();
        $notices = Notice::where('status','1')->orderBy('created_at','asc')->get();

        
        return view('pages.homePage', compact('heroSection', 'bannerSection', 'aboutSection', 'whyChooseUs', 'serviceBlogs', 'howWeWork', 'testimonials', 'blogs', 'theraphy_cards', 'qualifiedTherapist_content', 'qualifiedTherapists', 'notices'));
    }
}
