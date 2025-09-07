@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-bold text-gray-900">Editar Categoría</h1>
                    <a href="{{ route('admin.categorias.index') }}" 
                       class="text-gray-600 hover:text-gray-900 transition duration-300">
                        <i class="fas fa-arrow-left mr-2"></i>Volver
                    </a>
                </div>
            </div>

            <form action="{{ route('admin.categorias.update', $categoria) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Nombre -->
                    <div>
                        <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre de la Categoría *
                        </label>
                        <input type="text" 
                               id="nombre" 
                               name="nombre" 
                               value="{{ old('nombre', $categoria->nombre) }}"
                               class="w-full px-3 py-2 border @error('nombre') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Ej: Arquitectura Colonial"
                               required>
                        @error('nombre')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Descripción -->
                    <div>
                        <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-2">
                            Descripción
                        </label>
                        <textarea id="descripcion" 
                                  name="descripcion" 
                                  rows="4"
                                  class="w-full px-3 py-2 border @error('descripcion') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Descripción detallada de la categoría...">{{ old('descripcion', $categoria->descripcion) }}</textarea>
                        @error('descripcion')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Estado Activo -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" 
                                   name="activo" 
                                   value="1"
                                   {{ old('activo', $categoria->activo) ? 'checked' : '' }}
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-900">Categoría activa</span>
                        </label>
                        <p class="mt-1 text-sm text-gray-500">Las categorías inactivas no se mostrarán en el frontend</p>
                    </div>

                    <!-- Información adicional -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-gray-900 mb-2">Información</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                            <div>
                                <span class="font-medium">Contenidos asociados:</span>
                                {{ $categoria->contenidos->count() }}
                            </div>
                            <div>
                                <span class="font-medium">Creado:</span>
                                {{ $categoria->created_at->format('d/m/Y H:i') }}
                            </div>
                            @if($categoria->updated_at != $categoria->created_at)
                            <div>
                                <span class="font-medium">Última actualización:</span>
                                {{ $categoria->updated_at->format('d/m/Y H:i') }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.categorias.index') }}" 
                       class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-300">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300">
                        <i class="fas fa-save mr-2"></i>Actualizar Categoría
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
