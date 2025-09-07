<?php


namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Contenido;
use App\Models\Categoria;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Contenido::where('estado', 'publicado')->with(['categoria', 'autor']);
        
        // UC02: Buscar contenido
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('titulo', 'like', "%{$search}%")
                  ->orWhere('resumen', 'like', "%{$search}%")
                  ->orWhere('cuerpo', 'like', "%{$search}%");
            });
        }
        
        // UC03: Filtrar por categoría - CORREGIDO
        if ($request->filled('categoria') && $request->categoria != '') {
            $query->where('categoria_id', $request->categoria);
        }
        
        $contenidos = $query->latest()->paginate(10);
        $categorias = Categoria::where('activo', true)->get(); // Solo categorías activas
        
        return view('welcome', compact('contenidos', 'categorias'));
    }
}