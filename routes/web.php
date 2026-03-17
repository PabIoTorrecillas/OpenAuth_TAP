<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SocialAuthController;

Route::get('/', function () {
    return view('welcome');
});

// Página de login pública
Route::get('/login', fn() => view('auth.login'))
    ->name('login');

// Paso 1: Redirigir al proveedor OAuth
Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])
    ->name('auth.social.redirect')
    ->where('provider', 'discord|github');

// Paso 3: Recibir el callback del proveedor
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->name('auth.social.callback')
    ->where('provider', 'discord|github');

// Logout
Route::post('/logout', [SocialAuthController::class, 'logout'])
    ->name('logout');

// Ruta protegida (requiere autenticación)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))
        ->name('dashboard');
});