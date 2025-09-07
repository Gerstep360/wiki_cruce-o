<?php

use App\Http\Controllers\Web\ProfileController;
use Illuminate\Support\Facades\Route;

// UC07: Ver/editar perfil (requiere autenticación)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
