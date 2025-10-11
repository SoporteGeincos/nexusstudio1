@extends('layouts.app')

@section('header', 'Gestión de Estados')
{{-- Agregamos un subencabezado para contexto --}}
@section('subheader', 'Administración centralizada de todos los estados utilizados en el sistema.')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

    <!-- Contenedor de la Lista (Tabla Blanca) -->
    <div class="bg-white/95 p-6 md:p-10 rounded-2xl shadow-3xl border-t-4 border-geincos-primary">

        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">
                Estados Registrados <span class="text-geincos-primary text-4xl font-black">({{ $estados->count() }})</span>
            </h1>
            {{-- Botón de Agregar con estilo animado y shadow --}}
            <a href="{{ route('estados.create') }}" 
               class="animated-button px-6 py-2.5 bg-geincos-primary text-white rounded-full font-semibold text-sm shadow-lg hover:bg-geincos-primary/90 focus:outline-none focus:ring-4 focus:ring-geincos-primary/50 transition">
                + Agregar Nuevo Estado
            </a>
        </div>

        <!-- Barra de Búsqueda y Filtro (Mejora de Usabilidad) -->
        <div class="mb-6">
            <input 
                type="text" 
                placeholder="Buscar estado por nombre..." 
                class="w-full px-4 py-2 border border-gray-300 rounded-full focus:ring-geincos-primary focus:border-geincos-primary transition duration-150 shadow-sm"
                {{-- NOTA: Aquí se integraría la lógica de filtrado, por ejemplo, usando Alpine.js o Livewire para filtrar los resultados de la tabla en tiempo real. --}}
            >
        </div>

        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-geincos-primary/10">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                            ID
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                            Nombre del Estado
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($estados as $estado)
                    {{-- Fila interactiva al pasar el mouse --}}
                    <tr class="hover:bg-geincos-primary/5 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $estado->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $estado->nombre }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 flex gap-3">
                            
                            <!-- Botón Editar -->
                            <a href="{{ route('estados.edit', $estado->id) }}" 
                               class="animated-button px-4 py-1.5 text-xs font-semibold rounded-full text-white bg-yellow-500 hover:bg-yellow-600 shadow-md transition duration-150">
                                Editar
                            </a>
                            
                            <!-- Botón Eliminar -->
                            <form action="{{ route('estados.destroy', $estado->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="animated-button px-4 py-1.5 text-xs font-semibold rounded-full text-white bg-red-600 hover:bg-red-700 shadow-md transition duration-150"
                                        {{-- NOTA: Se ha reemplazado window.confirm() con un marcador de posición para un modal personalizado, siguiendo las mejores prácticas. --}}
                                        onclick="event.preventDefault(); if (confirmCustomModal('¿Está seguro de que desea eliminar el estado &quot;{{ $estado->nombre }}&quot;?')) { this.closest('form').submit(); }"
                                >
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    @if($estados->isEmpty())
                    <tr>
                        <td colspan="3" class="px-6 py-10 text-center text-lg text-gray-500 bg-gray-50/50">
                            No hay estados registrados.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
        
    </div>
</div>
@endsection
