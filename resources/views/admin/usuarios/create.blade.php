@extends('layouts.app')

@section('title', 'Nuevo Usuario - Admin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Nuevo Usuario</h1>
                <p class="mt-2 text-gray-600">Crear una nueva cuenta de usuario en el sistema</p>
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
        <form action="{{ route('admin.usuarios.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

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
                       value="{{ old('name') }}" 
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
                       value="{{ old('email') }}" 
                       required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">
                    El usuario utilizará este email para iniciar sesión
                </p>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Contraseña *
                </label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Mínimo 8 caracteres</p>
            </div>

            <!-- Password Confirmation -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                    Confirmar contraseña *
                </label>
                <input type="password" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       required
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
                               {{ old('role') == 'admin' ? 'checked' : '' }}
                               class="h-4 w-4 text-primary focus:ring-primary border-gray-300 mt-1">
                        <span class="ml-3">
                            <span class="font-medium text-gray-900 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                Administrador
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
                               {{ old('role', 'escritor') == 'escritor' ? 'checked' : '' }}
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
                               {{ old('role') == 'visitante' ? 'checked' : '' }}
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
                               {{ old('email_verified', true) ? 'checked' : '' }}
                               class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                        <span class="ml-3 text-sm">
                            <span class="font-medium text-gray-900">Marcar email como verificado</span>
                            <span class="text-gray-500 block">El usuario no necesitará verificar su correo electrónico</span>
                        </span>
                    </label>
                </div>
            </div>

            <!-- Info Box -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">Información sobre roles</h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <ul class="list-disc list-inside space-y-1">
                                <li><strong>Administrador:</strong> Control total del sistema</li>
                                <li><strong>Escritor:</strong> Gestión de contenidos patrimoniales</li>
                                <li><strong>Visitante:</strong> Solo lectura y perfil personal</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.usuarios.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200">
                    Cancelar
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition duration-200 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Crear Usuario
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
