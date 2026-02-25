<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MangaController;

Route::get('/', function () {
    return redirect('/manga');
});

Route::resource('manga', MangaController::class)->except(['show']);
