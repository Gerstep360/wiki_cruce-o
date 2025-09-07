@extends('layouts.app')

@section('title', 'Editar Usuario - Admin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Editar Usuario</h1>
                <p class="mt-2 text-gray-600">Modificando: <span class="font-medium">{{ $usuario->name }}</span></p>
            </div>
            <a href="{{ route('admin.usuarios.index') }}" 
               class="text-gray-600 hover:text-gray-900 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Volver a Usuarios
            </a>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-sm border">
        <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Información Personal -->
            <div class="pb-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Información Personal</h3>
                <p class="mt-1 text-sm text-gray-600">Datos básicos del usuario</p>
            </div>

            <!-- Nombre -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nombre completo *
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name', $usuario->name) }}" 
                       required 
                       autofocus
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Correo electrónico *
                </label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email', $usuario->email) }}" 
                       required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">
                    Si cambias el email, el usuario deberá verificarlo nuevamente
                </p>
            </div>

            <!-- Password Section -->
            <div class="pb-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Cambiar Contraseña</h3>
                <p class="mt-1 text-sm text-gray-600">Solo completa si quieres cambiar la contraseña actual</p>
            </div>

            <!-- New Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Nueva contraseña
                </label>
                <input type="password" 
                       id="password" 
                       name="password"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Deja en blanco para mantener la actual. Mínimo 8 caracteres si cambias.</p>
            </div>

            <!-- Password Confirmation -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                    Confirmar nueva contraseña
                </label>
                <input type="password" 
                       id="password_confirmation" 
                       name="password_confirmation"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
            </div>

            <!-- Rol y Permisos -->
            <div class="pb-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Rol y Permisos</h3>
                <p class="mt-1 text-sm text-gray-600">Define el nivel de acceso del usuario</p>
            </div>

            <!-- Rol -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-3">
                    Rol del usuario *
                </label>
                <div class="space-y-4">
                    <label class="flex items-start">
                        <input type="radio" 
                               name="role" 
                               value="admin" 
                               {{ old('role', $usuario->role) == 'admin' ? 'checked' : '' }}
                               @if($usuario->id === auth()->id()) disabled @endif
                               class="h-4 w-4 text-primary focus:ring-primary border-gray-300 mt-1">
                        <span class="ml-3">
                            <span class="font-medium text-gray-900 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                Administrador
                                @if($usuario->id === auth()->id()) <span class="text-xs text-gray-500 ml-2">(Tu cuenta)</span> @endif
                            </span>
                            <span class="text-gray-500 block text-sm">
                                Acceso completo al sistema: gestionar usuarios, categorías, contenidos y configuración
                            </span>
                        </span>
                    </label>
                    
                    <label class="flex items-start">
                        <input type="radio" 
                               name="role" 
                               value="escritor" 
                               {{ old('role', $usuario->role) == 'escritor' ? 'checked' : '' }}
                               @if($usuario->id === auth()->id()) disabled @endif
                               class="h-4 w-4 text-primary focus:ring-primary border-gray-300 mt-1">
                        <span class="ml-3">
                            <span class="font-medium text-gray-900 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                                Escritor
                            </span>
                            <span class="text-gray-500 block text-sm">
                                Puede crear, editar y eliminar sus propios contenidos. Puede ver categorías
                            </span>
                        </span>
                    </label>
                    
                    <label class="flex items-start">
                        <input type="radio" 
                               name="role" 
                               value="visitante" 
                               {{ old('role', $usuario->role) == 'visitante' ? 'checked' : '' }}
                               @if($usuario->id === auth()->id()) disabled @endif
                               class="h-4 w-4 text-primary focus:ring-primary border-gray-300 mt-1">
                        <span class="ml-3">
                            <span class="font-medium text-gray-900 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Visitante
                            </span>
                            <span class="text-gray-500 block text-sm">
                                Solo puede visualizar contenidos públicos y gestionar su perfil personal
                            </span>
                        </span>
                    </label>
                </div>
                @error('role')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @if($usuario->id === auth()->id())
                    <p class="mt-2 text-xs text-yellow-600">No puedes cambiar tu propio rol por seguridad.</p>
                @endif
            </div>

            <!-- Estado de Verificación -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-3">
                    Estado de la cuenta
                </label>
                <div class="space-y-3">
                    <label class="flex items-center">
                        <input type="checkbox" 
                               name="email_verified" 
                               value="1" 
                               {{ old('email_verified', $usuario->email_verified_at ? true : false) ? 'checked' : '' }}
                               class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                        <span class="ml-3 text-sm">
                            <span class="font-medium text-gray-900">Email verificado</span>
                            <span class="text-gray-500 block">
                                @if($usuario->email_verified_at)
                                    Verificado el {{ $usuario->email_verified_at->format('d/m/Y H:i') }}
                                @else
                                    El usuario aún no ha verificado su email
                                @endif
                            </span>
                        </span>
                    </label>
                </div>
            </div>

            <!-- Estadísticas del Usuario -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h3 class="text-sm font-medium text-gray-900 mb-3">Estadísticas del Usuario</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="text-center">
                        <p class="text-lg font-bold text-gray-900">{{ $usuario->contenidos->count() }}</p>
                        <p class="text-sm text-gray-600">Contenidos Creados</p>
                    </div>
                    <div class="text-center">
                        <p class="text-lg font-bold text-gray-900">{{ $usuario->created_at->format('d/m/Y') }}</p>
                        <p class="text-sm text-gray-600">Fecha de Registro</p>
                    </div>
                    <div class="text-center">
                        <p class="text-lg font-bold text-gray-900">{{ $usuario->updated_at->diffForHumans() }}</p>
                        <p class="text-sm text-gray-600">Última Actividad</p>
                    </div>
                </div>
            </div>

            <!-- Warning if has contents -->
            @if($usuario->contenidos->count() > 0)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">Atención</h3>
                            <p class="mt-1 text-sm text-yellow-700">
                                Este usuario tiene <strong>{{ $usuario->contenidos->count() }} contenidos asociados</strong>. 
                                Si cambias su rol o lo eliminas, esto puede afectar la visibilidad de esos contenidos.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                <div>
                    <!-- Delete Button -->
                    @if($usuario->id !== auth()->id())
                        <form action="{{ route('admin.usuarios.destroy', $usuario) }}" 
                              method="POST" 
                              class="inline"
                              onsubmit="return confirm('¿Estás seguro de eliminar este usuario? Esta acción no se puede deshacer y eliminará todos sus contenidos asociados.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="px-4 py-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition duration-200 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Eliminar Usuario
                            </button>
                        </form>
                    @endif
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.usuarios.index') }}" 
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
    </div>
</div>
@endsection
