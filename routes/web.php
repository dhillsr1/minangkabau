<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CulinaryController;
use App\Http\Controllers\DesktopAppController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Content routes (Orang 4)
|--------------------------------------------------------------------------
| Tiap halaman bisa dibuka langsung via URL, dan juga dimuat sebagai isi
| window lewat ?partial=1 atau request AJAX (lihat ContentController).
*/

Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');

Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{destination:slug}', [DestinationController::class, 'show'])->name('destinations.show');

Route::get('/culinary', [CulinaryController::class, 'index'])->name('culinary.index');
Route::get('/culinary/{culinary:slug}', [CulinaryController::class, 'show'])->name('culinary.show');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Endpoint JSON untuk launcher & dock (Orang 3).
Route::get('/api/apps', [DesktopAppController::class, 'index'])->name('api.apps');
