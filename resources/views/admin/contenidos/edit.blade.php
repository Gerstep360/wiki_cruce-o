@extends('layouts.app')

@section('title', 'Editar Contenido - Admin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Editar Contenido</h1>
                <p class="mt-2 text-gray-600">Modifica: <span class="font-medium">{{ $contenido->titulo }}</span></p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('contenidos.show', $contenido->id) }}" 
                   class="text-blue-600 hover:text-blue-800 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Ver público
                </a>
                <a href="{{ route('admin.contenidos.index') }}" 
                   class="text-gray-600 hover:text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Volver a Contenidos
                </a>
            </div>
        </div>
    </div>

    <!-- Alerts Container -->
    <div id="alert-container" class="mb-4"></div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-sm border">
        <form action="{{ route('admin.contenidos.update', $contenido) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Título -->
            <div>
                <label for="titulo" class="block text-sm font-medium text-gray-700 mb-2">
                    Título del contenido *
                </label>
                <input type="text" 
                       id="titulo" 
                       name="titulo" 
                       value="{{ old('titulo', $contenido->titulo) }}" 
                       required 
                       autofocus
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('titulo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Descripción -->
            <div>
                <label for="resumen" class="block text-sm font-medium text-gray-700 mb-2">
                    Descripción breve *
                </label>
                <textarea id="resumen" 
                          name="resumen" 
                          rows="3" 
                          required
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('resumen', $contenido->resumen) }}</textarea>
                @error('resumen')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">
                    Breve resumen que aparecerá en los listados (máximo 200 caracteres)
                </p>
            </div>

            <!-- Contenido -->
            <div>
                <label for="cuerpo" class="block text-sm font-medium text-gray-700 mb-2">
                    Contenido completo *
                </label>
                <textarea id="cuerpo" 
                          name="cuerpo" 
                          rows="12" 
                          required
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('cuerpo', $contenido->cuerpo) }}</textarea>
                @error('cuerpo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">
                    Contenido completo del artículo. Puedes usar Markdown para dar formato.
                </p>
            </div>

            <!-- Categoría -->
            <div>
                <label for="categoria_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Categoría *
                </label>
                <select id="categoria_id" 
                        name="categoria_id" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    <option value="">Selecciona una categoría</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}" {{ old('categoria_id', $contenido->categoria_id) == $categoria->id ? 'selected' : '' }}>
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('categoria_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Imagen Actual -->
            @if($contenido->portada_url)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Imagen actual
                    </label>
                    <div class="flex items-center space-x-4">
                        <img src="{{ $contenido->portada_url }}" alt="Imagen actual" class="h-20 w-20 object-cover rounded-lg border">
                        <div>
                            <p class="text-sm text-gray-600">Imagen actual del contenido</p>
                            <p class="text-xs text-gray-500">Sube una nueva imagen para reemplazarla</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Nueva Imagen -->
            <div>
                <label for="imagen" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $contenido->portada_url ? 'Nueva imagen' : 'Imagen principal' }}
                </label>
                
                <!-- Dropzone -->
                <div id="dropzone" class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-gray-400 transition-colors cursor-pointer">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-600">
                            <label for="imagen" class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-primary/80 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary">
                                <span>Subir archivo</span>
                                <input id="imagen" name="imagen" type="file" class="sr-only" accept="image/jpeg,image/png,image/jpg,image/gif">
                            </label>
                            <p class="pl-1">o arrastra y suelta</p>
                        </div>
                        <p class="text-xs text-gray-500">PNG, JPG, GIF hasta 2MB</p>
                    </div>
                </div>

                <!-- Vista Previa -->
                <div id="image-preview" class="mt-4 hidden">
                    <div class="relative">
                        <img id="preview-img" src="" alt="Vista previa" class="max-w-full h-48 object-cover rounded-lg border">
                        <button type="button" id="remove-preview" class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <p class="mt-2 text-sm text-green-600 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Imagen válida y lista para subir
                    </p>
                </div>

                @error('imagen')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- URL de Imagen (alternativa) -->
            <div>
                <label for="imagen_url" class="block text-sm font-medium text-gray-700 mb-2">
                    O URL de imagen
                </label>
                <input type="url" 
                       id="imagen_url" 
                       name="imagen_url" 
                       value="{{ old('imagen_url') }}" 
                       placeholder="https://ejemplo.com/imagen.jpg"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('imagen_url')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">
                    Si no subes archivo, puedes usar una URL de imagen externa
                </p>
            </div>

            <!-- Estado de Publicación -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-3">
                    Estado de publicación
                </label>
                <div class="space-y-3">
                    <label class="flex items-center">
                        <input type="radio" 
                               name="estado" 
                               value="publicado" 
                               {{ old('estado', $contenido->estado) == 'publicado' ? 'checked' : '' }}
                               class="h-4 w-4 text-primary focus:ring-primary border-gray-300">
                        <span class="ml-3 text-sm">
                            <span class="font-medium text-gray-900">Publicado</span>
                            <span class="text-gray-500 block">El contenido es visible para todos los usuarios</span>
                        </span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" 
                               name="estado" 
                               value="borrador"
                               {{ old('estado', $contenido->estado) == 'borrador' ? 'checked' : '' }}
                               class="h-4 w-4 text-primary focus:ring-primary border-gray-300">
                        <span class="ml-3 text-sm">
                            <span class="font-medium text-gray-900">Borrador</span>
                            <span class="text-gray-500 block">Solo visible para administradores</span>
                        </span>
                    </label>
                </div>
                @error('estado')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Estadísticas -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h3 class="text-sm font-medium text-gray-900 mb-3">Estadísticas del Contenido</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="text-center">
                        <p class="text-lg font-bold text-gray-900">{{ $contenido->autor->name }}</p>
                        <p class="text-sm text-gray-600">Autor</p>
                    </div>
                    <div class="text-center">
                        <p class="text-lg font-bold text-gray-900">{{ $contenido->created_at->format('d/m/Y') }}</p>
                        <p class="text-sm text-gray-600">Fecha de Creación</p>
                    </div>
                    <div class="text-center">
                        <p class="text-lg font-bold text-gray-900">{{ $contenido->updated_at->diffForHumans() }}</p>
                        <p class="text-sm text-gray-600">Última Modificación</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.contenidos.index') }}" 
                       class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Guardar Cambios
                    </button>
                </div>
            </div>
        </form>

        <!-- Delete Button (formulario separado) -->
        @if(auth()->user()->role === 'admin')
            <div class="px-6 pb-6">
                <form action="{{ route('admin.contenidos.destroy', $contenido) }}" 
                      method="POST" 
                      class="inline"
                      onsubmit="return confirm('¿Estás seguro de eliminar este contenido? Esta acción no se puede deshacer.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-4 py-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Eliminar Contenido
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('imagen');
    const dropzone = document.getElementById('dropzone');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const removePreview = document.getElementById('remove-preview');
    const alertContainer = document.getElementById('alert-container');

    // Tipos de archivo válidos
    const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
    const maxSize = 2 * 1024 * 1024; // 2MB

    // Función para mostrar alertas
    function showAlert(message, type = 'error') {
        const alertHTML = `
            <div class="bg-${type === 'error' ? 'red' : 'green'}-100 border border-${type === 'error' ? 'red' : 'green'}-400 text-${type === 'error' ? 'red' : 'green'}-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">${type === 'error' ? 'Error!' : 'Éxito!'}</strong>
                <span class="block sm:inline"> ${message}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                    <svg class="fill-current h-6 w-6 text-${type === 'error' ? 'red' : 'green'}-500" role="button" viewBox="0 0 20 20">
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </span>
            </div>
        `;
        alertContainer.innerHTML = alertHTML;
        setTimeout(() => {
            alertContainer.innerHTML = '';
        }, 5000);
    }

    // Función para validar archivo
    function validateFile(file) {
        if (!validTypes.includes(file.type)) {
            showAlert('Tipo de archivo no válido. Solo se permiten JPG, PNG y GIF.');
            return false;
        }
        
        if (file.size > maxSize) {
            showAlert('El archivo es demasiado grande. Máximo 2MB.');
            return false;
        }
        
        return true;
    }

    // Función para mostrar vista previa
    function showPreview(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            imagePreview.classList.remove('hidden');
            dropzone.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }

    // Función para limpiar vista previa
    function clearPreview() {
        imagePreview.classList.add('hidden');
        dropzone.classList.remove('hidden');
        imageInput.value = '';
        previewImg.src = '';
    }

    // Event listener para input file
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            if (validateFile(file)) {
                showPreview(file);
                showAlert('Imagen cargada correctamente.', 'success');
            } else {
                clearPreview();
            }
        }
    });

    // Event listener para drag and drop
    dropzone.addEventListener('dragover', function(e) {
        e.preventDefault();
        dropzone.classList.add('border-primary', 'bg-primary/5');
    });

    dropzone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        dropzone.classList.remove('border-primary', 'bg-primary/5');
    });

    dropzone.addEventListener('drop', function(e) {
        e.preventDefault();
        dropzone.classList.remove('border-primary', 'bg-primary/5');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            const file = files[0];
            if (validateFile(file)) {
                // Asignar archivo al input
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                imageInput.files = dataTransfer.files;
                
                showPreview(file);
                showAlert('Imagen cargada correctamente.', 'success');
            }
        }
    });

    // Click en dropzone
    dropzone.addEventListener('click', function() {
        imageInput.click();
    });

    // Remover vista previa
    removePreview.addEventListener('click', function() {
        clearPreview();
    });
});
</script>
@endsection