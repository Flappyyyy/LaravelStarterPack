<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Backend\ContactMessageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\PageController;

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

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::resource('contact-us', controller: ContactMessageController::class)
    ->only(['create', 'store']);

Route::get('admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout.submit');
Route::prefix('admin')->middleware('auth')->group(function () {

    Route::view('/dashboard', 'backend.pages.dashboard.dashboard')
        ->name('dashboard');

    Route::get('contactus', [ContactMessageController::class, 'index'])->name('contactus.index');

});