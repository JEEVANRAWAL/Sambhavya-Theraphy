<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\web\AboutController;
use App\Http\Controllers\web\BlogController;
use App\Http\Controllers\web\BookingController;
use App\Http\Controllers\web\ContactController as WebContactController;
use App\Http\Controllers\web\DepartmentController;
use App\Http\Controllers\web\FunnelController;
use App\Http\Controllers\web\GalleryController;
use App\Http\Controllers\web\HomePageController;
use App\Http\Controllers\web\PublicationController;
use App\Http\Controllers\web\ReportController;
use App\Http\Controllers\web\ResourceCategoryController;
use App\Http\Controllers\web\ResourceController;
use App\Http\Controllers\web\SearchController;
use App\Http\Controllers\web\ServiceController;
use App\Http\Controllers\web\SitemapController;
use App\Http\Controllers\web\TeamController;
use App\Http\Controllers\web\VideoController;
use Illuminate\Support\Facades\Route;

Route::get('/sambhavya-admin/login', [AuthController::class, 'login'])->name('login');

Route::post('authenticate', [AuthController::class, 'authentication'])->name('admin.auth');

Route::get('/', [HomePageController::class, 'index'])->name('home.index');
Route::get('contact', [HomePageController::class, 'contact'])->name('web.contact.index');
Route::post('contact/store', [ContactController::class, 'store'])->name('web.contact.store');

// publication-reports routes
Route::get('publications', [PublicationController::class, 'index'])->name('web.publication.index');
Route::get('publication-reports/{publication}', [PublicationController::class, 'show'])->name('web.publication.reports');

// report routes
Route::get('reports/{slug}', [ReportController::class, 'show'])->name('web.report.show');

// resource route
Route::get('resourceCategories', [ResourceCategoryController::class, 'index'])->name('web.resourceCategory.index');
Route::get('resourceCategory-resources/{resource_category}', [ResourceCategoryController::class, 'show'])->name('web.resourceCategory.resources');
Route::get('resource/{slug}', [ResourceController::class, 'show'])->name('web.resource.show');

// department team route
Route::get('department', [DepartmentController::class, 'index'])->name('web.department.index');
Route::get('department-teams/{department}', [DepartmentController::class, 'show'])->name('web.department.teams');
Route::get('team/{team}', [TeamController::class, 'show'])->name('web.team.show');

// blog routes
Route::get('blogs', [BlogController::class, 'index'])->name('web.blog.index');
Route::get('blog/{slug}', [BlogController::class, 'show'])->name('web.blog.details');

// contact routes
Route::get('contact', [WebContactController::class, 'index'])->name('web.contact.index');

// search route
Route::get('search', [SearchController::class, 'index'])->name('web.search.index');

// service routes
Route::get('services', [ServiceController::class, 'index'])->name('web.service.index');
Route::get('service/{id}', [ServiceController::class, 'show'])->name('web.service.show');

// funnel routes
Route::get('book/appointment', [FunnelController::class, 'therapyTypes'])->name('web.funnel.types');
Route::get('appointment', [FunnelController::class, 'index'])->name('web.funnel.index');

// booking route
Route::post('booking', [BookingController::class, 'store'])->name('web.booking.store');

// about route
Route::get('about', [AboutController::class, 'index'])->name('web.about.index');

// gallery route
Route::get('gallery', [GalleryController::class, 'index'])->name('web.gallery.index');
Route::get('gallery/album/{album}', [GalleryController::class, 'show'])->name('web.gallery.album.show');

// video route
Route::get('videos', [VideoController::class, 'index'])->name('web.video.index');

// sitemap route
Route::get('sitemap.xml', [SitemapController::class, 'index'])->name('web.sitemap');
