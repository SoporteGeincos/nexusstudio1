@extends('layouts.app')

{{-- Definición de estilos reutilizando la paleta de GEINCOS y el botón animado --}}
@push('styles')
<style>
    :root {
        --geincos-primary: #7b53fe; /* Púrpura Vibrante */
    }
    .bg-geincos-primary { background-color: var(--geincos-primary); }
    .border-geincos-primary { border-color: var(--geincos-primary); }
    .text-geincos-primary { color: var(--geincos-primary); }
    .hover\:bg-geincos-primary\/90:hover { background-color: rgba(123, 83, 254, 0.9); }

    /* Estilo para simular Tailwind's shadow-3xl */
    .shadow-3xl {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04), 0 0 0 1px rgba(0, 0, 0, 0.05);
    }
    
    /* Estilo de botón animado de referencia */
    .animated-button {
        transition: background-color 0.2s, transform 0.2s, box-shadow 0.2s;
        font-weight: 600;
        letter-spacing: 0.05em;
    }
    .animated-button:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.15);
    }
</style>
@endpush

@section('header', 'Detalle de IP Troncal')
@section('subheader', 'Información completa del registro de IP Troncal #{{ $ipTroncal->id }}.')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

    <!-- Contenedor de Detalle (Estilo Tarjeta GEINCOS) -->
    <div class="bg-white p-8 md:p-12 rounded-2xl shadow-3xl border-t-4 border-geincos-primary">

        <div class="flex justify-between items-start mb-8 border-b pb-4">
            <h1 class="text-3xl font-extrabold text-gray-900">
                IP Troncal #<span class="text-geincos-primary">{{ $ipTroncal->id }}</span>
            </h1>
            
            {{-- Botón de Edición (Ruta y estilo coherente) --}}
            <!-- <a href="{{ route('ip_troncales.edit', $ipTroncal) }}"
                class="animated-button px-6 py-2 bg-yellow-500 text-white rounded-full font-semibold text-sm shadow-md hover:bg-yellow-600 transition">
                Editar Registro
            </a> -->
        </div>

        <dl class="space-y-6">
            {{-- Detalle Proveedor --}}
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center p-4 bg-gray-50 rounded-lg shadow-sm">
                <dt class="text-lg font-medium text-gray-700">Proveedor:</dt>
                <dd class="mt-1 text-xl font-semibold text-gray-900 sm:mt-0 sm:ml-4">
                    {{ $ipTroncal->proveedor->nombre ?? 'N/A' }}
                </dd>
            </div>

            {{-- Detalle IP Troncal --}}
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center p-4 bg-gray-50 rounded-lg shadow-sm">
                <dt class="text-lg font-medium text-gray-700">IP Troncal (Primaria):</dt>
                <dd class="mt-1 text-2xl font-bold text-geincos-primary sm:mt-0 sm:ml-4">
                    {{ $ipTroncal->ip_troncal }}
                </dd>
            </div>

            {{-- Detalle IP Secundaria --}}
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center p-4 bg-gray-50 rounded-lg shadow-sm">
                <dt class="text-lg font-medium text-gray-700">IP Secundaria:</dt>
                <dd class="mt-1 text-xl font-semibold text-gray-900 sm:mt-0 sm:ml-4">
                    {{ $ipTroncal->ip_troncal_secundaria ?? '-' }}
                </dd>
            </div>
            
            {{-- Aquí se podrían agregar campos de auditoría como created_at, updated_at si estuvieran disponibles --}}
            @if(isset($ipTroncal->created_at))
            <div class="text-right pt-4 border-t text-sm text-gray-500">
                Creado: {{ $ipTroncal->created_at->format('d/m/Y H:i') }}
            </div>
            @endif
        </dl>

        {{-- Botón Volver (Mantiene estilo secundario) --}}
        <div class="mt-8">
            <a href="{{ route('ip_troncales.index') }}" 
               class="animated-button inline-flex items-center px-6 py-3 border border-gray-300 shadow-sm text-sm font-bold rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition duration-150">
                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H16a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Volver al Listado
            </a>
        </div>

    </div>
</div>
@endsection
