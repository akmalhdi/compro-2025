<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstructorController;
use App\Models\About;
use App\Models\Category;
use App\Models\Home;
use App\Models\Instructor;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $homes = Home::orderBy('id', 'desc')->limit(3)->get();
    $abouts = About::orderBy('id', 'desc')->first();
    $team = Instructor::orderBy('id', 'desc')->get();
    $category = Category::first();
    return view('compro.index', compact('homes', 'abouts', 'team', 'category'));
})->name('home.index');

Route::get('about', function () {
    $abouts = About::orderBy('id', 'desc')->first();
    $team = Instructor::orderBy('id', 'desc')->limit(4)->get();
    return view('compro.about', compact('abouts', 'team'));
})->name('about');

Route::get('courses', function () {
    $category = Category::first();
    return view('compro.courses', compact('category'));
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

Route::resource('about-admin', AboutController::class);

Route::resource('instructor', InstructorController::class);

Route::resource('category', CategoryController::class);
