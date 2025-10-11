@extends('layouts.app')

{{-- Definición de estilos reutilizando la paleta de GEINCOS y el botón animado --}}
@push('styles')
<style>
    :root {
        --geincos-primary: #7b53fe; /* Púrpura Vibrante */
    }
    .bg-geincos-primary { background-color: var(--geincos-primary); }
    .bg-geincos-primary\/10 { background-color: rgba(123, 83, 254, 0.1); } /* 10% opacidad */
    .border-geincos-primary { border-color: var(--geincos-primary); }
    .text-geincos-primary { color: var(--geincos-primary); }
    .hover\:bg-geincos-primary\/90:hover { background-color: rgba(123, 83, 254, 0.9); }
    .focus\:ring-geincos-primary\/50:focus { --tw-ring-color: rgba(123, 83, 254, 0.5); }
    .hover\:bg-geincos-primary\/5:hover { background-color: rgba(123, 83, 254, 0.05); }

    /* Estilo para simular Tailwind's shadow-3xl */
    .shadow-3xl {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04), 0 0 0 1px rgba(0, 0, 0, 0.05);
    }
    
    /* Estilo de botón animado de referencia */
    .animated-button {
        transition: background-color 0.2s, transform 0.2s, box-shadow 0.2s;
    }
    .animated-button:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.15);
    }
</style>
@endpush

@section('header', 'Gestión de IP Troncales')
@section('subheader', 'Administración centralizada de todas las direcciones IP troncales de proveedores.')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

    <!-- Contenedor de la Lista (Tabla Blanca con Estilo GEINCOS) -->
    <div class="bg-white/95 p-6 md:p-10 rounded-2xl shadow-3xl border-t-4 border-geincos-primary">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 mb-4 sm:mb-0">
                IP Troncales Registradas <span class="text-geincos-primary text-4xl font-black">({{ $ipTroncales->count() ?? 0 }})</span>
            </h1>
            
            {{-- Botón de Agregar con estilo animado y shadow --}}
            <a href="{{ route('ip_troncales.create') }}"
                class="animated-button px-6 py-2.5 bg-geincos-primary text-white rounded-full font-semibold text-sm shadow-lg hover:bg-geincos-primary/90 focus:outline-none focus:ring-4 focus:ring-geincos-primary/50 transition">
                + Agregar IP Troncal
            </a>
        </div>

        {{-- Mensaje de Sesión (Estilizado) --}}
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md" role="alert">
                <p class="font-bold">Éxito</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        {{-- Barra de Búsqueda (Placeholder, sin funcionalidad) --}}
        <div class="mb-6">
            <input
                type="text"
                placeholder="Buscar por IP o Proveedor..."
                class="w-full px-4 py-2 border border-gray-300 rounded-full focus:ring-geincos-primary focus:border-geincos-primary transition duration-150 shadow-sm"
                {{-- NOTA: Aquí iría la lógica de filtrado --}}>
        </div>

        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-geincos-primary/10">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                            ID
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                            Proveedor
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                            IP Troncal
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                            IP Secundaria
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($ipTroncales as $ip)
                    {{-- Fila interactiva al pasar el mouse --}}
                    <tr class="hover:bg-geincos-primary/5 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $ip->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $ip->proveedor->nombre ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $ip->ip_troncal }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $ip->ip_troncal_secundaria ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 flex gap-3">

                            {{-- Botón Ver (Azul) --}}
                            <a href="{{ route('ip_troncales.show', $ip) }}"
                                class="animated-button px-4 py-1.5 text-xs font-semibold rounded-full text-white bg-blue-500 hover:bg-blue-600 shadow-md transition duration-150">
                                Ver
                            </a>

                            {{-- Botón Editar (Amarillo) --}}
                            <a href="{{ route('ip_troncales.edit', $ip) }}"
                                class="animated-button px-4 py-1.5 text-xs font-semibold rounded-full text-white bg-yellow-500 hover:bg-yellow-600 shadow-md transition duration-150">
                                Editar
                            </a>

                            {{-- Botón Eliminar (Rojo) --}}
                            <form action="{{ route('ip_troncales.destroy', $ip) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="animated-button px-4 py-1.5 text-xs font-semibold rounded-full text-white bg-red-600 hover:bg-red-700 shadow-md transition duration-150"
                                    onclick="return confirm('¿Está seguro de que desea eliminar la IP troncal {{ $ip->ip_troncal }}?');">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-lg text-gray-500 bg-gray-50/50">
                            No hay IP Troncales registradas.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Aquí puedes agregar la paginación si $ipTroncales es un objeto Paginator --}}

    </div>
</div>
@endsection
