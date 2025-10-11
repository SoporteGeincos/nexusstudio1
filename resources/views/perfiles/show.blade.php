@extends('layouts.app')

@section('header', 'Mi Perfil')

{{-- Definición de estilos reutilizando la paleta de GEINCOS --}}
@push('styles')
<style>
    :root {
        --geincos-primary: #7b53fe;
        /* Púrpura Vibrante */
        --geincos-accent: #9b7efd;
        /* Púrpura Más Claro */
        --geincos-light: #f5f3ff;
        /* Fondo muy claro para contraste */
    }

    .bg-geincos-primary {
        background-color: var(--geincos-primary);
    }

    .bg-geincos-accent {
        background-color: var(--geincos-accent);
    }

    .border-geincos-primary {
        border-color: var(--geincos-primary);
    }

    .text-geincos-primary {
        color: var(--geincos-primary);
    }

    /* Estilo principal de la tarjeta de perfil */
    .profile-card {
        background: white;
        border-radius: 1.5rem;
        overflow: hidden;
        /* Importante para la cabecera */
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(0, 0, 0, 0.05);
        /* Sombra más grande */
        transition: box-shadow 0.3s ease-in-out;
    }

    .profile-card:hover {
        box-shadow: 0 30px 60px -15px rgba(123, 83, 254, 0.3), 0 0 0 1px rgba(0, 0, 0, 0.05);
    }

    /* Efecto de botón mejorado */
    .animated-button {
        transition: background-color 0.2s, transform 0.2s, box-shadow 0.2s;
        font-weight: 600;
        letter-spacing: 0.05em;
    }

    .animated-button:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.15);
    }

    /* Responsive para la descripción larga */
    .user-description {
        line-height: 1.6;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto profile-card">

    <!-- 1. CABECERA / BANNER (Estilo Red Social) -->
    <div class="h-40 bg-geincos-primary relative">
        {{-- Banner de color vibrante (simula una imagen de cabecera de red social) --}}
        <div class="absolute inset-0 bg-gradient-to-r from-geincos-primary to-geincos-accent opacity-90"></div>
    </div>

    <!-- 2. CONTENIDO PRINCIPAL DEL PERFIL -->
    <div class="px-8 sm:px-12 pt-0 pb-10">

        <!-- Sección de Foto y Nombre -->
        <div class="flex flex-col sm:flex-row items-start sm:items-end gap-6 -mt-16 pb-6 border-b border-gray-100">

            <!-- Foto de Perfil -->
            <div class="flex-shrink-0 relative **z-10**">
                <img src="{{ Auth::user()->profile_photo_url ?? 'https://placehold.co/128x128/f5f3ff/7b53fe?text=U' }}"
                    alt="Foto de perfil"
                    class="h-32 w-32 rounded-full object-cover border-4 border-white shadow-xl ring-4 ring-geincos-light">
                {{-- Indicador de estado o rol --}}
                <span class="absolute bottom-2 right-2 h-5 w-5 bg-green-500 rounded-full border-2 border-white" title="Activo"></span>
            </div>

            <!-- Nombre y Título -->
            <div class="flex-1 min-w-0 mt-4 sm:mt-0">
                <h2 class="text-3xl font-bold text-gray-900 tracking-tight">
                    {{ Auth::user()->name }}
                </h2>
                <p class="text-xl text-geincos-primary font-medium mt-1">
                    {{ Auth::user()->job_title ?? 'Miembro del Equipo GEINCOS' }}
                </p>
            </div>

            <!-- Botones de Acción (flotando a la derecha) -->
            <div class="flex gap-3 pt-4 sm:pt-0">
                <a href="{{ route('perfil.edit') }}"
                    class="flex items-center bg-geincos-primary text-white px-5 py-2 rounded-lg animated-button shadow-md text-sm">
                    {{-- Icono Lucide: Edit --}}
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                    </svg>
                    Editar
                </a>
                <a href="{{ route('perfil.change-password') }}"
                    class="flex items-center bg-gray-200 text-gray-700 px-5 py-2 rounded-lg animated-button shadow-md text-sm hover:bg-gray-300">
                    {{-- Icono Lucide: Lock --}}
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 11c1.104 0 2-.896 2-2V7a4 4 0 10-8 0v2c0 1.104.896 2 2 2h4z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 11v10h14V11H5z"></path>
                    </svg>
                    Cambiar Contraseña
                </a>

            </div>
        </div>

        <!-- 3. DETALLE: Descripción y Contacto (Dos Columnas) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-8">

            <!-- Columna 1: Descripción Larga -->
            <div class="lg:col-span-2">
                <h3 class="text-xl font-semibold text-gray-800 mb-3 border-b pb-2">Sobre Mí</h3>
                <p class="text-gray-700 user-description text-base">
                    {{ Auth::user()->description ?? '¡Hola! Soy un miembro de GEINCOS. Edita tu perfil para añadir una descripción sobre tus funciones, experiencia o intereses. ¡Haz que tu perfil destaque en la red de GEINCOS!' }}
                </p>
            </div>

            <!-- Columna 2: Contacto y Stats Simulados -->
            <div class="lg:col-span-1 bg-geincos-light p-6 rounded-xl border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    {{-- Icono Lucide: Info --}}
                    <svg class="w-5 h-5 mr-2 text-geincos-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Información
                </h3>

                {{-- Email --}}
                <div class="flex items-center text-gray-700 mb-3">
                    {{-- Icono Lucide: Mail --}}
                    <svg class="w-5 h-5 mr-3 text-geincos-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="truncate text-sm">{{ Auth::user()->email }}</span>
                </div>

                {{-- Stats Falsas para el look de Red Social --}}
                <div class="pt-4 mt-4 border-t border-gray-200">
                    <!-- <h4 class="text-sm font-bold text-gray-600 mb-3 uppercase tracking-wider">Actividad</h4> -->
                    <div class="flex justify-between items-center text-center">
                        <!-- <div class="flex-1">
                            <p class="text-2xl font-bold text-geincos-primary">12</p>
                            <p class="text-xs text-gray-500">Documentos</p>
                        </div>
                        <div class="flex-1 border-l border-r border-gray-200">
                            <p class="text-2xl font-bold text-geincos-primary">8</p>
                            <p class="text-xs text-gray-500">Proyectos</p>
                        </div>
                        <div class="flex-1">
                            <p class="text-2xl font-bold text-geincos-primary">2d</p>
                            <p class="text-xs text-gray-500">Última Conexión</p>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection