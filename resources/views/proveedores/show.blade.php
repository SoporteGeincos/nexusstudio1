@extends('layouts.app')

@section('header', 'Gestión de Proveedores')
@section('subheader', 'Detalle del proveedor: ' . $proveedore->nombre)

@section('content')
<div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

    <!-- Contenedor de Detalle (Tarjeta) -->
    <div class="bg-white p-6 md:p-10 rounded-2xl shadow-2xl border-t-4 border-geincos-accent">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 border-b pb-4">
            <h1 class="text-3xl font-extrabold text-gray-900 leading-tight">
                Detalle del Proveedor: <span class="text-geincos-primary">{{ $proveedore->nombre }}</span>
            </h1>
            
            <div class="mt-4 sm:mt-0 flex space-x-3">
                <!-- Botón Editar -->
                <!-- <a href="{{ route('proveedores.edit', $proveedore) }}"
                    class="animated-button px-5 py-2 text-sm font-semibold rounded-full text-white bg-yellow-500 hover:bg-yellow-600 shadow-md transition duration-150">
                    Editar
                </a> -->

                <!-- Botón Eliminar (Formulario) -->
                <!-- <form action="{{ route('proveedores.destroy', $proveedore) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="animated-button px-5 py-2 text-sm font-semibold rounded-full text-white bg-red-600 hover:bg-red-700 shadow-md transition duration-150"
                        onclick="return confirm('¿Está seguro de que desea eliminar al proveedor {{ $proveedore->nombre }}?');">
                        Eliminar
                    </button>
                </form> -->
            </div>
        </div>

        <!-- Sección de Detalles Principales (Grid) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6 text-gray-700">
            
            <!-- Nombre y Contacto -->
            <div class="space-y-6">
                <div>
                    <dt class="text-sm font-bold text-gray-500 uppercase tracking-wider">Nombre del Proveedor</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ $proveedore->nombre }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-bold text-gray-500 uppercase tracking-wider">Persona de Contacto</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ $proveedore->contacto }}</dd>
                </div>
            </div>

            <!-- Celulares y Teléfonos -->
            <div class="space-y-6">
                <div>
                    <dt class="text-sm font-bold text-gray-500 uppercase tracking-wider">Celular Principal</dt>
                    <dd class="mt-1 text-lg font-medium text-geincos-accent">{{ $proveedore->celular }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-bold text-gray-500 uppercase tracking-wider">Teléfono Fijo</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ $proveedore->telefono ?? 'N/A' }}</dd>
                </div>
            </div>

        </div>
        
        <hr class="my-8 border-gray-200">

        <!-- Sección de Correos y Celulares Alternos -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8 text-gray-700">
            
            <!-- Celulares Alternos -->
            <div>
                <dt class="text-sm font-bold text-geincos-primary uppercase tracking-wider mb-2">Celulares Alternos</dt>
                @if(!empty($proveedore->celulares_alternos) && ($celulares = json_decode($proveedore->celulares_alternos, true)))
                    <ul class="list-disc list-inside space-y-1 text-gray-700 pl-4">
                        @foreach($celulares as $cel)
                            <li class="text-base">{{ $cel }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-500 italic">No hay celulares alternos registrados.</p>
                @endif
            </div>
            
            <!-- Correos Alternos -->
            <div>
                <dt class="text-sm font-bold text-geincos-primary uppercase tracking-wider mb-2">Correos</dt>
                <p class="mt-1 text-lg font-medium text-gray-900 mb-2">{{ $proveedore->correo }} <span class="text-xs text-gray-500">(Principal)</span></p>

                @if(!empty($proveedore->correos_alternos) && ($correos = json_decode($proveedore->correos_alternos, true)))
                    <ul class="list-disc list-inside space-y-1 text-gray-700 pl-4">
                        @foreach($correos as $correo)
                            <li class="text-base">{{ $correo }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-500 italic">No hay correos alternos registrados.</p>
                @endif
            </div>

        </div>

        <!-- Botón Volver -->
        <div class="mt-10 pt-6 border-t border-gray-200">
            <a href="{{ route('proveedores.index') }}" 
               class="inline-flex items-center text-geincos-primary hover:text-geincos-accent font-semibold transition duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Volver a la lista de proveedores
            </a>
        </div>
    </div>
</div>
@endsection
