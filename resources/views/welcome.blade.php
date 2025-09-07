@extends('layouts.app')

@section('title', 'Inicio - Patrimonio Cruceño')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Hero Section -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            Descubre el Patrimonio Cruceño
        </h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Explora la riqueza cultural, histórica y natural de Santa Cruz
        </p>
    </div>

    <!-- Search and Filter -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form method="GET" action="{{ route('home') }}" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" 
                       name="q" 
                       value="{{ request('q') }}" 
                       placeholder="Buscar contenido..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div class="md:w-48">
                <select name="categoria" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todas las categorías</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}" 
                                {{ request('categoria') == $categoria->id ? 'selected' : '' }}>
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                Buscar
            </button>
            
            <!-- Botón Limpiar -->
            @if(request('q') || request('categoria'))
                <a href="{{ route('home') }}" 
                   class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition duration-200 text-center">
                    Limpiar
                </a>
            @endif
        </form>
    </div>

    <!-- Content Grid -->
    @if($contenidos->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @foreach($contenidos as $contenido)
                <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-200">
                    @if($contenido->portada_url)
                        <img src="{{ $contenido->portada_url }}" 
                             alt="{{ $contenido->titulo }}" 
                             class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    @endif
                    
                    <div class="p-6">
                        <div class="flex items-center mb-2">
                            <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                {{ $contenido->categoria->nombre }}
                            </span>
                        </div>
                        
                        <h2 class="text-xl font-semibold text-gray-900 mb-2">
                            <a href="{{ route('contenidos.show', $contenido->id) }}" 
                               class="hover:text-blue-600 transition duration-200">
                                {{ $contenido->titulo }}
                            </a>
                        </h2>
                        
                        @if($contenido->resumen)
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                {{ Str::limit($contenido->resumen, 150) }}
                            </p>
                        @endif
                        
                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <span>Por {{ $contenido->autor->name }}</span>
                            <span>{{ $contenido->created_at->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Pagination - CORREGIDO para mantener filtros -->
        <div class="flex justify-center">
            {{ $contenidos->appends(request()->query())->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">No se encontró contenido</h3>
            <p class="text-gray-600">
                @if(request('q') || request('categoria'))
                    Intenta ajustar tus filtros de búsqueda.
                @else
                    Aún no hay contenido publicado.
                @endif
            </p>
            
            <!-- Botón limpiar cuando no hay resultados -->
            @if(request('q') || request('categoria'))
                <div class="mt-4">
                    <a href="{{ route('home') }}" 
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                        Ver todo el contenido
                    </a>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection