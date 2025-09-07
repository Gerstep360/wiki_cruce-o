<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Contenido;
use Illuminate\Http\Request;

class ContenidoPublicController extends Controller
{
    public function show($id)
    {
        $contenido = Contenido::with(['categoria', 'autor'])->findOrFail($id);
        
        // UC04: Público si publicado; autor/admin pueden ver borrador
        if ($contenido->estado === 'borrador') {
            if (!auth()->check() || 
                (auth()->user()->id !== $contenido->autor_id && auth()->user()->rol !== 'admin')) {
                abort(404);
            }
        }
        
        return view('contenido.show', compact('contenido'));
    }
}
