<?php

use App\Http\Controllers\ImageController;
use App\Http\Controllers\LoginController;
use App\Http\Middleware\RequireUploadLogin;
use Illuminate\Support\Facades\Route;

Route::get('/', [ImageController::class, 'index']);

Route::get('/images/{image}', [ImageController::class, 'show'])
    ->name('images.show');

Route::get('/login', [LoginController::class, 'create'])
    ->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->middleware('throttle:5,1');

Route::middleware(RequireUploadLogin::class)->group(function () {
    Route::view('/upload', 'upload')->name('upload');

    Route::post('/upload', [ImageController::class, 'store']);

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');
});
