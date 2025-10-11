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
    .focus\:ring-geincos-primary:focus { --tw-ring-color: var(--geincos-primary); }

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

@section('header', 'Detalle de Prefijo de Operador')
@section('subheader', 'Información completa del registro de Prefijo #{{ $prefijos_operador->id }}.')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

    <!-- Contenedor de Detalle (Estilo Tarjeta GEINCOS - ELABORADO) -->
    <div class="bg-white p-8 md:p-12 rounded-2xl shadow-3xl border-t-4 border-geincos-primary">

        <div class="flex justify-between items-start mb-8 border-b pb-4">
            <h1 class="text-3xl font-extrabold text-gray-900">
                Prefijo de Operador #<span class="text-geincos-primary">{{ $prefijos_operador->id }}</span>
            </h1>
            
            {{-- Botón de Edición (Ruta y estilo coherente) --}}
            <a href="{{ route('prefijos_operadores.edit', $prefijos_operador) }}"
                class="animated-button inline-flex items-center px-6 py-2 bg-yellow-500 text-white rounded-lg font-bold text-sm shadow-md hover:bg-yellow-600 transition">
                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                    <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                </svg>
                Editar Registro
            </a>
        </div>

        <dl class="space-y-6">
            {{-- Detalle Operador --}}
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center p-4 bg-gray-50 rounded-lg shadow-sm">
                <dt class="text-lg font-medium text-gray-700">Operador Asociado:</dt>
                <dd class="mt-1 text-xl font-semibold text-gray-900 sm:mt-0 sm:ml-4">
                    {{ $prefijos_operador->operador->nombre ?? 'N/A' }}
                </dd>
            </div>

            {{-- Detalle Prefijo --}}
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center p-4 bg-gray-50 rounded-lg shadow-sm">
                <dt class="text-lg font-medium text-gray-700">Prefijo (Código):</dt>
                <dd class="mt-1 text-2xl font-bold text-geincos-primary sm:mt-0 sm:ml-4">
                    {{ $prefijos_operador->prefijo }}
                </dd>
            </div>

            {{-- Detalle Ejemplo --}}
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center p-4 bg-gray-50 rounded-lg shadow-sm">
                <dt class="text-lg font-medium text-gray-700">Ejemplo de Uso:</dt>
                <dd class="mt-1 text-xl font-semibold text-gray-900 sm:mt-0 sm:ml-4">
                    {{ $prefijos_operador->ejemplo ?? '-' }}
                </dd>
            </div>
            
            {{-- Campos de Auditoría --}}
            <div class="text-right pt-4 border-t text-sm text-gray-500 space-y-1">
                @if(isset($prefijos_operador->created_at))
                <p><strong>Creado:</strong> {{ $prefijos_operador->created_at->format('d/m/Y H:i') }}</p>
                @endif
                @if(isset($prefijos_operador->updated_at))
                <p><strong>Última Actualización:</strong> {{ $prefijos_operador->updated_at->format('d/m/Y H:i') }}</p>
                @endif
            </div>
        </dl>

        {{-- Botón Volver (Mantiene estilo secundario) --}}
        <div class="mt-8">
            <a href="{{ route('prefijos_operadores.index') }}" 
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
