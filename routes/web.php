<?php

use App\Http\Controllers\Admin\AdminController as AdminAdminController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PortfolioController;

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::get('/admin/dashboard', function(){
        return view('admin.dashboard');
    });
});

require __DIR__.'/auth.php';

Route::resource('admin/blogs', BlogController::class);

Route::resource('admin/portfolio', PortfolioController::class);



// Frontend route to show portfolios
Route::get('/portfolio', [PortfolioController::class, 'frontendIndex'])->name('portfolio.frontend');

// Optional: single project page
Route::get('/portfolio/{portfolio}', [PortfolioController::class, 'show'])->name('portfolio.show');


Route::get('/blogs', [BlogController::class, 'frontendIndex'])->name('blogs.frontend');
Route::get('/blogs/{blog}', [BlogController::class, 'show'])->name('blogs.show');
