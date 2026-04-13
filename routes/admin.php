<?php

//test routes

use App\Http\Controllers\HeroSectionController;
use Illuminate\Support\Facades\Route;


// new routes
Route::post('logout', [UserController::class, 'logout'])->name('logout');
Route::get('change-password', [UserController::class, 'showChangePasswordForm'])->name('change.password');
Route::post('update-password', [UserController::class, 'changePassword'])->name('update.password');

Route::get('hero-section', [HeroSectionController::class, 'index'])->name('hero_section.index');
Route::post('hero-section/update/{hero_section}', [HeroSectionController::class, 'update'])->name('hero_section.update');

Route::get('test', function () {
  return view('admin.pages.hero_section.index');
})->name('test.index');