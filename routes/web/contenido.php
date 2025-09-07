<?php

use App\Http\Controllers\Web\ContenidoPublicController;
use Illuminate\Support\Facades\Route;

// UC04: Ver detalle de contenido público
Route::get('/contenidos/{id}', [ContenidoPublicController::class, 'show'])->name('contenidos.show');
