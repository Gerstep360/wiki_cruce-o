<?php

use App\Http\Controllers\Web\HomeController;
use Illuminate\Support\Facades\Route;

// UC01-UC03: Ver inicio, buscar y filtrar contenido
Route::get('/', [HomeController::class, 'index'])->name('home');
