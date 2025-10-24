<?php

use App\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PagesController::class, 'home']);
Route::get('/accueil', [PagesController::class, 'accueil'])->name('accueil');
Route::get('/services', [PagesController::class, 'services'])->name('services');
Route::get('/apropos', [PagesController::class, 'apropos'])->name('apropos');