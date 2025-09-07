@extends('layouts.app')

@section('title', $contenido->titulo . ' - Patrimonio Cruceño')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="mb-8">
        <ol class="flex items-center space-x-2 text-sm text-gray-500">
            <li><a href="{{ route('home') }}" class="hover:text-primary">Inicio</a></li>
            <li>/</li>
            <li class="text-gray-900">{{ $contenido->titulo }}</li>
        </ol>
    </nav>

    <!-- Article Header -->
    <header class="mb-8">
        <div class="mb-4">
            <span class="inline-block bg-primary/10 text-primary text-sm px-3 py-1 rounded-full">
                {{ $contenido->categoria->nombre }}
            </span>
            @if($contenido->estado === 'borrador')
                <span class="inline-block bg-yellow-100 text-yellow-800 text-sm px-3 py-1 rounded-full ml-2">
                    Borrador
                </span>
            @endif
        </div>
        
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            {{ $contenido->titulo }}
        </h1>
        
        @if($contenido->resumen)
            <p class="text-xl text-gray-600 mb-6 leading-relaxed">
                {{ $contenido->resumen }}
            </p>
        @endif
        
        <div class="flex items-center justify-between pb-6 border-b border-gray-200">
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-primary text-white rounded-full flex items-center justify-center font-semibold">
                        {{ substr($contenido->autor->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">{{ $contenido->autor->name }}</p>
                        <p class="text-sm text-gray-500">Autor</p>
                    </div>
                </div>
            </div>
            
            <div class="text-right">
                <p class="text-sm text-gray-500">Publicado el</p>
                <p class="font-medium text-gray-900">{{ $contenido->created_at->format('d/m/Y') }}</p>
            </div>
        </div>
    </header>

    <!-- Featured Image -->
    @if($contenido->portada_url)
        <div class="mb-8">
            <img src="{{ $contenido->portada_url }}" 
                 alt="{{ $contenido->titulo }}" 
                 class="w-full h-96 object-cover rounded-lg shadow-lg">
        </div>
    @endif

    <!-- Article Content -->
    <article class="prose prose-lg max-w-none">
        <div class="text-gray-700 leading-relaxed">
            {!! nl2br(e($contenido->cuerpo)) !!}
        </div>
    </article>

    <!-- Article Footer -->
    <footer class="mt-12 pt-8 border-t border-gray-200">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-500">Categoría:</span>
                <span class="bg-gray-100 text-gray-800 text-sm px-3 py-1 rounded-full">
                    {{ $contenido->categoria->nombre }}
                </span>
            </div>
            
            @auth
                @if(auth()->user()->id === $contenido->autor_id || auth()->user()->role === 'admin')
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('admin.contenidos.edit', $contenido->id) }}" 
                           class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition duration-200">
                            Editar
                        </a>
                        
                        @if(auth()->user()->role === 'admin')
                            <form method="POST" action="{{ route('admin.contenidos.destroy', $contenido->id) }}" 
                                  class="inline" 
                                  onsubmit="return confirm('¿Estás seguro de eliminar este contenido?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-600 text-white px-4 py-2 rounded-md text-sm hover:bg-red-700 transition duration-200">
                                    Eliminar
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            @endauth
        </div>
    </footer>

    <!-- Back to Home -->
    <div class="mt-8 text-center">
        <a href="{{ route('home') }}" 
           class="inline-flex items-center text-primary hover:text-primary/80 transition duration-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Volver al inicio
        </a>
    </div>
</div>
@endsection
