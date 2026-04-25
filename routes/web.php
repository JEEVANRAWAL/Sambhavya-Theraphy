<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\web\HomePageController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\ResourceCategoryController;
use Illuminate\Support\Facades\Route;


Route::get('/nag/login', [AuthController::class, 'login'])->name('login');

Route::post('authenticate', [AuthController::class, 'authentication'])->name('admin.auth');

Route::get('/', [HomePageController::class,'index'])->name('home.index');
Route::get('publication-reports/{publication}', [PublicationController::class,'showReports'])->name('web.publication.reports');
Route::get('resourceCategory-resources/{resource_category}', [ResourceCategoryController::class,'showResources'])->name('web.resourceCategory.resources');
Route::get('department-teams/{department}', [DepartmentController::class,'showTeams'])->name('web.department.teams');
Route::get('blogs', [BlogController::class,'index'])->name('web.blog.index');
Route::get('contact', [HomePageController::class,'contact'])->name('web.contact.index');
Route::post('contact/store', [ContactController::class,'store'])->name('web.contact.store');