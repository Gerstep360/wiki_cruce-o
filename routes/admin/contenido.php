<?php

use App\Http\Controllers\Admin\ContenidoController;
use Illuminate\Support\Facades\Route;

// UC08-UC11: CRUD contenidos (escritor/admin)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('contenidos', ContenidoController::class);
    Route::patch('contenidos/{contenido}/toggle-estado', [ContenidoController::class, 'toggleEstado'])->name('contenidos.toggle-estado');
});
