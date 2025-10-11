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

@section('header', 'Gestión de Prefijos de Operadores')
@section('subheader', 'Administración de prefijos telefónicos asociados a los diferentes operadores.')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

    <!-- Contenedor de la Lista (Tabla Blanca) -->
    <div class="bg-white/95 p-6 md:p-10 rounded-2xl shadow-3xl border-t-4 border-geincos-primary">

        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">
                Prefijos Registrados <span class="text-geincos-primary text-4xl font-black">({{ $prefijos->count() }})</span>
            </h1>
            
            {{-- Botón de Agregar con estilo animado y shadow --}}
            <a href="{{ route('prefijos_operadores.create') }}"
                class="animated-button px-6 py-2.5 bg-geincos-primary text-white rounded-full font-semibold text-sm shadow-lg hover:bg-geincos-primary/90 focus:outline-none focus:ring-4 focus:ring-geincos-primary/50 transition">
                + Agregar Prefijo
            </a>
        </div>

        @if(session('success'))
            {{-- Mensaje de éxito estilizado --}}
            <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-md">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-geincos-primary/10">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                            ID
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                            Operador
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                            Prefijo
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                            Ejemplo
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-geincos-primary">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($prefijos as $prefijo)
                        {{-- Fila interactiva al pasar el mouse --}}
                        <tr class="hover:bg-geincos-primary/5 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $prefijo->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $prefijo->operador->nombre ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">{{ $prefijo->prefijo }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $prefijo->ejemplo }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 flex gap-3">
                                
                                 {{-- Botón ver --}}
                                <a href="{{ route('prefijos_operadores.show', $prefijo) }}"
                                    class="animated-button px-4 py-1.5 text-xs font-semibold rounded-full text-white bg-blue-500 hover:bg-blue-600 shadow-md transition duration-150">
                                    Ver
                                </a>

                                {{-- Botón Editar --}}
                                <a href="{{ route('prefijos_operadores.edit', $prefijo) }}"
                                    class="animated-button px-4 py-1.5 text-xs font-semibold rounded-full text-white bg-yellow-500 hover:bg-yellow-600 shadow-md transition duration-150">
                                    Editar
                                </a>

                                {{-- Botón Eliminar --}}
                                <form action="{{ route('prefijos_operadores.destroy', $prefijo) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="animated-button px-4 py-1.5 text-xs font-semibold rounded-full text-white bg-red-600 hover:bg-red-700 shadow-md transition duration-150"
                                        onclick="return confirm('¿Está seguro de que desea eliminar el prefijo {{ $prefijo->prefijo }}?');">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-lg text-gray-500 bg-gray-50/50">
                                No hay prefijos de operadores registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
