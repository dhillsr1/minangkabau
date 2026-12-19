<?php

use Illuminate\Support\Facades\Route;

// CATATAN (Orang 1): route dummy untuk test layout. routes/web.php adalah milik Orang 4, silakan sesuaikan/rapikan.
Route::get('/', function () {
    return view('pages.home');
});
