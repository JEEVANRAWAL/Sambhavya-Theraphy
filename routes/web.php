<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


Route::get('/nag/login', [AuthController::class, 'login'])->name('login');

Route::post('authenticate', [AuthController::class, 'authentication'])->name('admin.auth');

Route::get('/', function () {
    return view('pages.homePage');
});