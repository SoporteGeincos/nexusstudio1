@extends('layouts.app')

@section('header', 'Lista de Audífonos')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

        <!-- Contenedor de Botones: Flexbox para que queden uno al lado del otro -->
        <div class="flex space-x-4">
            
            <!-- Botón para agregar -->
            <a href="{{ route('audifonos.create') }}"
                class="animated-button px-6 py-2.5 bg-geincos-primary text-white rounded-full font-semibold text-sm shadow-lg hover:bg-geincos-primary/90 focus:outline-none focus:ring-4 focus:ring-geincos-primary/50 transition">
                Agregar Audífono
            </a>

            {{-- Botón Exportar a Excel MEJORADO con ícono y color verde --}}
            <a href="{{ route('audifonos.export') }}"
                class="animated-button inline-flex items-center px-6 py-2.5 bg-green-600 text-white rounded-full font-bold text-sm shadow-lg hover:bg-green-700 transition">
                {{-- Icono de Excel/Spreadsheet (documento con líneas) --}}
                <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Exportar a Excel
            </a>
        </div>


        @if($audifonos->isEmpty())
        <div class="p-6 bg-white rounded-xl shadow-md">
            <p class="text-gray-600">No hay audífonos registrados en el sistema.</p>
        </div>
        @else
        @php
        // Agrupar audífonos por oficina
        $audifonosPorOficina = $audifonos->groupBy(fn($a) => $a->oficina?->nombre ?? 'Sin oficina');
        @endphp

        @foreach($audifonosPorOficina as $nombreOficina => $audifonosOficina)

        <!-- Contenedor por Oficina -->
        <div class="bg-white p-6 rounded-xl shadow-2xl border-t-4 border-geincos-accent">
            <h2 class="text-2xl font-extrabold text-geincos-primary mb-4">Oficina: {{ $nombreOficina }}</h2>

            <!-- Contenedor Responsive de la Tabla -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">

                    <!-- Cabecera de la Tabla -->
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Código
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Modelo
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Marca
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Piso
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Estado
                            </th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Acciones
                            </th>
                        </tr>
                    </thead>

                    <!-- Cuerpo de la Tabla -->
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($audifonosOficina as $audifono)
                        <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">

                            <!-- Código -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                {{ $audifono->codigo }}
                            </td>

                            <!-- Modelo -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $audifono->marca?->modelo ?? 'Sin modelo' }}
                            </td>

                            <!-- Marca -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $audifono->marca?->nombre ?? 'Sin marca' }}
                            </td>

                            <!-- Piso -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $audifono->oficina?->piso ?? 'N/A' }}
                            </td>

                            <!-- Estado -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                             {{ $audifono->estado?->nombre == 'Disponible' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $audifono->estado?->nombre ?? 'Sin estado' }}
                                </span>
                            </td>

                            <!-- Acciones -->
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <div class="flex justify-center space-x-2">
                                    <!-- <a href="{{ route('audifonos.show', $audifono) }}" 
                                             class="text-blue-600 hover:text-blue-900 px-3 py-1 rounded-full border border-blue-600 hover:bg-blue-50 transition duration-150">
                                             Ver
                                         </a> -->
                                    <a href="{{ route('audifonos.edit', $audifono) }}"
                                        class="text-green-600 hover:text-green-900 px-3 py-1 rounded-full border border-green-600 hover:bg-green-50 transition duration-150">
                                        Editar
                                    </a>
                                    <form action="{{ route('audifonos.destroy', $audifono) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <!-- NOTA: Se mantiene el 'onclick="return confirm()"' para compatibilidad con Blade/Laravel -->
                                        <button type="submit"
                                            class="animated-button px-4 py-1.5 text-xs font-semibold rounded-full text-white bg-red-600 hover:bg-red-700 shadow-md transition duration-150"
                                            onclick="return confirm('¿Estás seguro de que deseas eliminar el audífono con código {{ $audifono->codigo }}?')">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endforeach

        @endif

    </div>
</div>
@endsection
