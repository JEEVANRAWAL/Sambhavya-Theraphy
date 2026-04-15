<?php

//test routes

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BannerSectionController;
use App\Http\Controllers\HeroSectionController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\WhyChooseUsController;
use Illuminate\Support\Facades\Route;


// new routes
Route::post('logout', [UserController::class, 'logout'])->name('logout');
Route::get('change-password', [UserController::class, 'showChangePasswordForm'])->name('change.password');
Route::post('update-password', [UserController::class, 'changePassword'])->name('update.password');

// hero section
Route::get('hero-section', [HeroSectionController::class, 'index'])->name('hero_section.index');
Route::post('hero-section/update/{hero_section}', [HeroSectionController::class, 'update'])->name('hero_section.update');

// banner section
Route::get('banner-section', [BannerSectionController::class, 'index'])->name('banner_section.index');
Route::post('banner-section/update/{banner_section}', [BannerSectionController::class,'update'])->name('banner_section.update');

// about section
Route::get('about-section', [AboutController::class, 'index'])->name('about_section.index');
Route::post('about-section/update/{about}', [AboutController::class,'update'])->name('about_section.update');

// why choose us section
Route::get('why-choose-us-section', [WhyChooseUsController::class, 'index'])->name('why_choose_us_section.index');
Route::post('why-choose-us-section/update/{why_choose_us}', [WhyChooseUsController::class,'update'])->name('why_choose_us_section.update');


Route::post('upload', [MediaController::class, 'upload'])->name('ckeditor.upload');


Route::get('test', function () {
  return view('admin.pages.hero_section.index');
})->name('test.index');