<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProducteController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return 'Hola, PixelStock!';
});


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/productes', [ProducteController::class, 'index'])
    ->name('productes.index');


Route::get('/productes/plataforma/{plataforma}',
    [ProducteController::class, 'perPlataforma']
)->name('productes.plataformes');
