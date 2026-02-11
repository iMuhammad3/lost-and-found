<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

/* AUTH ROUTES */
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout']);

/* ITEM ROUTES */
Route::get('/items/create', [ItemController::class, 'create'])
    ->middleware('auth');

Route::post('/items', [ItemController::class, 'store'])
    ->middleware('auth');

Route::get('/items', [ItemController::class, 'index']);
Route::get('/items/{item}', [ItemController::class, 'show']);

Route::get('/items/{item}/edit', [ItemController::class, 'edit'])
    ->middleware('auth');

Route::put('/items/{item}', [ItemController::class, 'update'])
    ->middleware('auth');

