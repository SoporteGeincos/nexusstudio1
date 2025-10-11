@extends('layouts.app')

@section('header', 'Gestión de VLANs')
{{-- Agregamos un subencabezado para contexto --}}
@section('subheader', 'Administración centralizada de todas las VLANs y su información asociada.')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

    <!-- Mensaje de éxito (movido arriba del contenedor principal para mejor visibilidad) -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg border border-green-200 font-medium max-w-7xl mx-auto">
            {{ session('success') }}
        </div>
    @endif

    <!-- Contenedor de la Lista (Tabla Blanca) -->
    <div class="bg-white/95 p-6 md:p-10 rounded-2xl shadow-2xl border-t-4 border-geincos-primary">

        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">
                VLANs Registradas <span class="text-geincos-primary text-4xl font-black">({{ $vlans->count() ?? 0 }})</span>
            </h1>
            {{-- Botón de Agregar con estilo animado y shadow --}}
            <a href="{{ route('vlans.create') }}"
                class="animated-button px-6 py-2.5 bg-geincos-primary text-white rounded-full font-semibold text-sm shadow-lg hover:bg-geincos-primary/90 focus:outline-none focus:ring-4 focus:ring-geincos-primary/50 transition inline-flex items-center">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Crear Nueva VLAN
            </a>
        </div>

        <!-- Barra de Búsqueda y Filtro (Mejora de Usabilidad) -->
        <div class="mb-6">
            <input
                type="text"
                placeholder="Buscar VLAN por ID, IP u Oficina..."
                class="w-full px-4 py-2 border border-gray-300 rounded-full focus:ring-geincos-primary focus:border-geincos-primary transition duration-150 shadow-sm"
                {{-- NOTA: Aquí se integraría la lógica de filtrado, por ejemplo, usando Alpine.js o Livewire. --}}>
        </div>

        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-geincos-primary/10">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">VLAN ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">Oficina</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">IP Base</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">DHCP</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($vlans as $vlan)
                    {{-- Fila interactiva al pasar el mouse --}}
                    <tr class="hover:bg-geincos-primary/5 transition duration-150">
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $vlan->id }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-geincos-accent font-bold">{{ $vlan->vlan }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $vlan->oficina->nombre }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $vlan->ip }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $vlan->dhcp }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 flex gap-3">

                            <!-- Botón Ver (Añadido) -->
                            <a href="{{ route('vlans.show', $vlan) }}"
                                class="text-geincos-primary hover:text-geincos-accent font-medium text-xs">
                                Ver
                            </a>

                            <!-- Botón Editar -->
                            <a href="{{ route('vlans.edit', $vlan) }}"
                                class="animated-button px-4 py-1.5 text-xs font-semibold rounded-full text-white bg-yellow-500 hover:bg-yellow-600 shadow-md transition duration-150">
                                Editar
                            </a>

                            <!-- Botón Eliminar -->
                            <form action="{{ route('vlans.destroy', $vlan) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="animated-button px-4 py-1.5 text-xs font-semibold rounded-full text-white bg-red-600 hover:bg-red-700 shadow-md transition duration-150"
                                    onclick="return confirm('¿Está seguro de que desea eliminar la VLAN {{ $vlan->vlan }}? Esta acción es irreversible.');">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-lg text-gray-500 bg-gray-50/50">
                            No hay VLANs registradas. Utilice el botón "Crear Nueva VLAN" para comenzar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
