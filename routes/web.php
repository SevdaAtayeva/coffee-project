<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;

use App\Http\Controllers\Admin\CoffeeController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\SubscriptionController;


Route::get('/', [FrontendController::class, 'home'])->name('home');

Route::get('/review', [FrontendController::class, 'review'])->name('review.front');


Route::resource('admin/coffees', CoffeeController::class);
Route::resource('admin/abouts', AboutController::class);
Route::resource('admin/blogs', BlogController::class);

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

Route::get('/coffees', [FrontendController::class, 'coffees'])->name('coffees.front');
Route::get('/coffees/{id}', [FrontendController::class,'show'])->name('coffees.show');

Route::get('/about', [FrontendController::class,'about'])->name('about.front');
Route::get('/blog', [FrontendController::class,'blog'])->name('blog.front');
Route::get('/blog/{id}', [FrontendController::class,'showBlog'])->name('blog.show');
Route::post('/subscribe', [SubscriptionController::class, 'store'])
    ->name('subscribe.store');
Route::get('/admin/subscriptions', [AdminSubscriptionController::class, 'index'])
    ->name('admin.subscriptions.index');

Route::delete('/admin/subscriptions/{id}', [AdminSubscriptionController::class, 'destroy'])
    ->name('admin.subscriptions.destroy');

