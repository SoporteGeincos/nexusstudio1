@extends('layouts.app')

@section('header', 'Migraciones de Oficinas')
@section('subheader', 'Visualiza la información completa de las oficinas registradas.')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <!-- Contenedor principal con estilo de tarjeta -->
        <div class="bg-white/95 p-6 md:p-10 rounded-2xl shadow-3xl border-t-4 border-geincos-primary">

            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900">
                    Oficinas Registradas <span class="text-geincos-primary text-4xl font-black">({{ $oficinas->count() }})</span>
                </h1>
                <!-- Botón Agregar Oficina -->
                <a href="{{ route('migracion_oficinas.create') }}"
                    class="animated-button px-6 py-2.5 bg-geincos-primary text-white rounded-full font-semibold text-sm shadow-lg hover:bg-geincos-primary/90 focus:outline-none focus:ring-4 focus:ring-geincos-primary/50 transition">
                    + Agregar Nueva Oficina
                </a>
            </div>

            @if($oficinas->isEmpty())
            <div class="p-6 text-center bg-gray-50 rounded-xl">
                <p class="text-lg text-gray-600 font-medium">
                    No hay oficinas de migración registradas en este momento.
                </p>
            </div>
            @else
            <!-- Tabla de Oficinas con estilo GEINCOS -->
            <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-geincos-primary/10">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                                Nombre
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                                Piso
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                                Estado
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                                Descripción
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($oficinas as $oficina)
                        <tr class="hover:bg-geincos-primary/5 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $oficina->nombre }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $oficina->piso }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                        {{ $oficina->estado === 'Activo' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $oficina->estado }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate" title="{{ $oficina->descripcion ?? 'Sin descripción proporcionada.' }}">
                                {{ $oficina->descripcion ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 flex gap-3">

                                {{-- Botón Editar --}}
                                <a href="{{ route('migracion_oficinas.edit', $oficina->id) }}"
                                    class="animated-button px-4 py-1.5 text-xs font-semibold rounded-full text-white bg-yellow-500 hover:bg-yellow-600 shadow-md transition duration-150">
                                    Editar
                                </a>

                                {{-- Botón Eliminar --}}
                                <form action="{{ route('migracion_oficinas.destroy', $oficina->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="animated-button px-4 py-1.5 text-xs font-semibold rounded-full text-white bg-red-600 hover:bg-red-700 shadow-md transition duration-150"
                                        onclick="return confirm('¿Está seguro de que desea eliminar la oficina {{ $oficina->nombre }}?');">
                                        Eliminar
                                    </button>

                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection