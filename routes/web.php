<?php

use App\Http\Controllers\ContactController;
use App\Models\About;
use App\Models\Blog;
use App\Models\Home;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home', [
        'home' => Home::query()->first(),
    ]);
})->name('home');

Route::get('/about', function () {
    return view('about', [
        'abouts' => About::query()->orderBy('id')->get(),
    ]);
})->name('about');

Route::get('/blog', function () {
    return view('blog', [
        'blogs' => Blog::query()->latest()->get(),
    ]);
})->name('blog');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');