<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GalleryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Api\ServiceController;



Route::post('/contacts', [ContactController::class, 'store']);
Route::get('/gallery', [GalleryController::class, 'index']);
Route::get('/gallery/{slug}', [GalleryController::class, 'show']);

Route::get('/services', [ServiceController::class, 'index']);
Route::get('/services/{slug}', [ServiceController::class, 'show']);
Route::post('/services', [ServiceController::class, 'store']);


