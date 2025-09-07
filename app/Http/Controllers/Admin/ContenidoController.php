<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contenido;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContenidoController extends Controller
{
    private function checkPermissions()
    {
        if (!auth()->check()) {
            abort(403, 'No autenticado');
        }
        
        if (!in_array(auth()->user()->role, ['escritor', 'admin'])) {
            abort(403, 'No tienes permisos para acceder a esta sección');
        }
    }

    public function index(Request $request)
    {
        $this->checkPermissions();
        
        $query = Contenido::with(['categoria', 'autor']);
        
        if (auth()->user()->role === 'escritor') {
            $query->where('autor_id', auth()->id());
        }
        
        // Filtro por categoría
        if ($request->filled('categoria')) {
            $query->where('categoria_id', $request->categoria);
        }
        
        // Filtro por estado
        if ($request->filled('estado')) {
            if ($request->estado === 'publicado') {
                $query->where('estado', 'publicado');
            } elseif ($request->estado === 'borrador') {
                $query->where('estado', 'borrador');
            }
        }
        
        // Filtro de búsqueda
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('titulo', 'like', "%{$buscar}%")
                  ->orWhere('resumen', 'like', "%{$buscar}%")
                  ->orWhere('cuerpo', 'like', "%{$buscar}%");
            });
        }
        
        $contenidos = $query->latest()->paginate(10);
        $categorias = Categoria::where('activo', true)->get();
        
        // Calcular estadísticas totales (sin paginación)
        $baseQuery = Contenido::query();
        if (auth()->user()->role === 'escritor') {
            $baseQuery->where('autor_id', auth()->id());
        }
        
        $totalContenidos = (clone $baseQuery)->count();
        $publicados = (clone $baseQuery)->where('estado', 'publicado')->count();
        $borradores = (clone $baseQuery)->where('estado', 'borrador')->count();
        
        return view('admin.contenidos.index', compact('contenidos', 'categorias', 'totalContenidos', 'publicados', 'borradores'));
    }

    public function create()
    {
        $this->checkPermissions();
        
        $categorias = Categoria::all();
        return view('admin.contenidos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $this->checkPermissions();
        
        $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'titulo' => 'required|string|max:150',
            'resumen' => 'required|string',
            'cuerpo' => 'required|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'imagen_url' => 'nullable|url',
            'estado' => 'required|in:borrador,publicado',
        ]);

        try {
            $data = $request->only(['categoria_id', 'titulo', 'resumen', 'cuerpo', 'estado']);
            $data['autor_id'] = auth()->id();
            
            // Manejar imagen
            if ($request->hasFile('imagen')) {
                $imagePath = $request->file('imagen')->store('contenidos', 'public');
                $data['portada_url'] = '/storage/' . $imagePath;
            } elseif ($request->filled('imagen_url')) {
                $data['portada_url'] = $request->imagen_url;
            }
            
            // Solo admin puede publicar directamente
            if (auth()->user()->role !== 'admin') {
                $data['estado'] = 'borrador';
            }

            $contenido = Contenido::create($data);
            
            return redirect()->route('admin.contenidos.index')->with('success', 'Contenido creado exitosamente');
        } catch (\Exception $e) {
            \Log::error('Error creando contenido: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Error al crear el contenido: ' . $e->getMessage());
        }
    }

    public function edit(Contenido $contenido)
    {
        $this->checkPermissions();
        
        // Escritor solo puede editar sus contenidos, admin puede editar todos
        if (auth()->user()->role === 'escritor' && $contenido->autor_id !== auth()->id()) {
            abort(403);
        }
        
        $categorias = Categoria::all();
        return view('admin.contenidos.edit', compact('contenido', 'categorias'));
    }

    public function update(Request $request, Contenido $contenido)
    {
        $this->checkPermissions();
        
        if (auth()->user()->role === 'escritor' && $contenido->autor_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'titulo' => 'required|string|max:150',
            'resumen' => 'nullable|string',
            'cuerpo' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'imagen_url' => 'nullable|url|max:255',
            'estado' => 'required|in:borrador,publicado',
        ]);

        try {
            $data = $request->only(['categoria_id', 'titulo', 'resumen', 'cuerpo', 'estado']);
            
            // Manejar imagen - ELIMINAR la anterior si se sube nueva
            if ($request->hasFile('imagen')) {
                // Eliminar imagen anterior si existe y es de storage local
                if ($contenido->portada_url && str_starts_with($contenido->portada_url, '/storage/')) {
                    $oldImagePath = str_replace('/storage/', '', $contenido->portada_url);
                    if (Storage::disk('public')->exists($oldImagePath)) {
                        Storage::disk('public')->delete($oldImagePath);
                    }
                }
                
                // Subir nueva imagen
                $imagePath = $request->file('imagen')->store('contenidos', 'public');
                $data['portada_url'] = '/storage/' . $imagePath;
                
            } elseif ($request->filled('imagen_url')) {
                // Si se proporciona URL, eliminar imagen local anterior si existe
                if ($contenido->portada_url && str_starts_with($contenido->portada_url, '/storage/')) {
                    $oldImagePath = str_replace('/storage/', '', $contenido->portada_url);
                    if (Storage::disk('public')->exists($oldImagePath)) {
                        Storage::disk('public')->delete($oldImagePath);
                    }
                }
                
                $data['portada_url'] = $request->imagen_url;
            }
            // Si no hay nueva imagen ni URL, mantener la existente
            
            // Solo admin puede cambiar estado de publicación
            if (auth()->user()->role !== 'admin') {
                unset($data['estado']); // Mantener el estado actual
            }

            $contenido->update($data);
            
            return redirect()->route('admin.contenidos.index')->with('success', 'Contenido actualizado exitosamente');
        } catch (\Exception $e) {
            \Log::error('Error actualizando contenido: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Error al actualizar el contenido: ' . $e->getMessage());
        }
    }

    public function destroy(Contenido $contenido)
    {
        $this->checkPermissions();
        
        // Solo admin puede eliminar
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        
        // Eliminar imagen asociada si existe y es de storage local
        if ($contenido->portada_url && str_starts_with($contenido->portada_url, '/storage/')) {
            $imagePath = str_replace('/storage/', '', $contenido->portada_url);
            if (Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
        }
        
        $contenido->delete();
        return redirect()->route('admin.contenidos.index')->with('success', 'Contenido eliminado');
    }

    public function toggleEstado(Contenido $contenido)
    {
        $this->checkPermissions();
        
        // Solo admin puede cambiar estado
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        
        $nuevoEstado = $contenido->estado === 'publicado' ? 'borrador' : 'publicado';
        $contenido->update(['estado' => $nuevoEstado]);
        
        $mensaje = $nuevoEstado === 'publicado' ? 'Contenido publicado' : 'Contenido cambiado a borrador';
        
        return redirect()->route('admin.contenidos.index')->with('success', $mensaje);
    }
}