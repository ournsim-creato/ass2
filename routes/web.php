<?php

use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'welcome'])->name('welcome');
Route::get('/about', [ShopController::class, 'about'])->name('about');
Route::get('/menu', [ShopController::class, 'menu'])->name('menu');
Route::get('/contact', [ShopController::class, 'contact'])->name('contact');
