<?php

use Illuminate\Support\Facades\Route;

// Rutas de autenticación
require __DIR__.'/auth/auth.php';

// Rutas públicas web
require __DIR__.'/web/home.php';
require __DIR__.'/web/contenido.php';

// Rutas de perfil de usuario
require __DIR__.'/web/profile.php';

// Rutas de administración
require __DIR__.'/admin/categoria.php';
require __DIR__.'/admin/contenido.php';
require __DIR__.'/admin/usuario.php';
