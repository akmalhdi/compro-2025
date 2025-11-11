<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('compro.index');
})->name('home.index');

Route::get('about', function () {
    return view('compro.about');
})->name('about');

Route::get('courses', function () {
    return view('compro.courses');
})->name('courses');

Route::get('contact', function () {
    return view('compro.contact');
})->name('contact');

Route::get('testimonial', function () {
    return view('compro.testimonial');
})->name('testimonial');

Route::get('team', function () {
    return view('compro.team');
})->name('team');

Route::get('login', function () {
    return view('admin.login');
})->name('login');

Route::get('app', function () {
    return view('admin.app');
})->name('app');

Route::resource('home-admin', HomeController::class);

Route::post('home-admin/store', [HomeController::class, 'store'])->name('home-admin/store');

// Route::resource('user', UserController::class);
