<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('libros.index'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/libros', [LibroController::class, 'index'])->name('libros.index');
    Route::post('/libros/{libro}/comprar', [LibroController::class, 'comprar'])
    ->name('libros.comprar');

    Route::middleware('admin')->group(function () {
        Route::get('/libros/create', [LibroController::class, 'create'])->name('libros.create');
        Route::post('/libros', [LibroController::class, 'store'])->name('libros.store');
        Route::get('/libros/{libro}/edit', [LibroController::class, 'edit'])->name('libros.edit');
        Route::put('/libros/{libro}', [LibroController::class, 'update'])->name('libros.update');
        Route::delete('/libros/{libro}', [LibroController::class, 'destroy'])->name('libros.destroy');

        Route::get('/usuarios/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/usuarios', [UserController::class, 'store'])->name('users.store');
    });
});