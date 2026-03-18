<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/solutions', function () {
    return view('solutions');
})->name('solutions');

Route::get('/portfolio', function () {
    return view('portfolio');
})->name('portfolio');

Route::get('/laptop-services', function () {
    return view('laptop-services');
})->name('laptop-services');
Route::get('/laptop-sales', function () {
    return view('laptop-sales');
})->name('laptop-sales');

Route::get('/accessories', function () {
    return view('accessories');
})->name('accessories');

Route::get('/infrastructure', function () {
    return view('infrastructure');
})->name('infrastructure');

use App\Http\Controllers\ContactController;

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

Route::get('/technologies', function () {
    return view('tech-stack');
})->name('technologies');