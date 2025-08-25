<?php

use App\Http\Controllers\EventController;

use App\Http\Controllers\MerchandiseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GalleryController;

Route::resource('gallery', GalleryController::class);

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::resource('events', EventController::class);

Route::resource('merchandises', MerchandiseController::class);
Route::resource('merchandise', MerchandiseController::class);