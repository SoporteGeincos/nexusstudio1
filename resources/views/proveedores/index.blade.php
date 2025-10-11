@extends('layouts.app')

@section('header', 'Gestión de Proveedores')
@section('subheader', 'Lista completa de proveedores de servicios de telefonía.')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

    <!-- Contenedor principal de la lista -->
    <div class="bg-white p-6 md:p-10 rounded-2xl shadow-2xl border-t-4 border-geincos-accent">

        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">
                Lista de Proveedores de Telefonía <span class="text-geincos-accent text-4xl font-black">({{ $proveedores->count() ?? 0 }})</span>
            </h1>
            
            <!-- Botón de Agregar con estilo mejorado -->
            <a href="{{ route('proveedores.create') }}" 
               class="bg-geincos-primary hover:bg-geincos-electric text-white px-6 py-3 rounded-full inline-block font-semibold shadow-lg transition duration-200 transform hover:scale-[1.02]">
                + Agregar Nuevo Proveedor
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-xl font-medium border border-green-300 transition duration-300 shadow-md">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-lg">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-geincos-primary/10">
                    <tr>
                        <th class="p-4 text-left text-xs font-bold uppercase tracking-wider text-geincos-primary">Nombre</th>
                        <th class="p-4 text-left text-xs font-bold uppercase tracking-wider text-geincos-primary">Contacto</th>
                        <th class="p-4 text-left text-xs font-bold uppercase tracking-wider text-geincos-primary">Celular Principal</th>
                        <th class="p-4 text-left text-xs font-bold uppercase tracking-wider text-geincos-primary">Teléfono Fijo</th>
                        <th class="p-4 text-left text-xs font-bold uppercase tracking-wider text-geincos-primary">Celulares Alternos</th>
                        <th class="p-4 text-left text-xs font-bold uppercase tracking-wider text-geincos-primary">Correo Principal</th>
                        <th class="p-4 text-left text-xs font-bold uppercase tracking-wider text-geincos-primary">Correos Alternos</th>
                        <th class="p-4 text-center text-xs font-bold uppercase tracking-wider text-geincos-primary">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($proveedores as $p)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="p-4 whitespace-nowrap font-semibold text-gray-900">{{ $p->nombre }}</td>
                        <td class="p-4 whitespace-nowrap text-gray-700">{{ $p->contacto }}</td>
                        <td class="p-4 whitespace-nowrap text-geincos-accent font-medium">{{ $p->celular }}</td>
                        <td class="p-4 whitespace-nowrap text-gray-500">{{ $p->telefono ?? '-' }}</td>
                        
                        <!-- Celulares alternos -->
                        <td class="p-4 text-gray-600">
                            @if($p->celulares_alternos)
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach(json_decode($p->celulares_alternos, true) ?? [] as $cel)
                                        <li class="text-xs">{{ $cel }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                        <td class="p-4 text-gray-700 break-words max-w-xs">{{ $p->correo }}</td>
                        
                        <!-- Correos alternos -->
                        <td class="p-4 text-gray-600">
                            @if($p->correos_alternos)
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach(json_decode($p->correos_alternos, true) ?? [] as $mail)
                                        <li class="text-xs">{{ $mail }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                        <td class="p-4 text-center whitespace-nowrap">
                            <div class="flex justify-center space-x-2">
                                <a href="{{ route('proveedores.show', $p) }}" 
                                   class="text-blue-600 hover:bg-blue-50 px-3 py-1 rounded-full border border-blue-600 text-xs font-medium transition duration-150">
                                    Ver
                                </a>
                                <a href="{{ route('proveedores.edit', $p) }}" 
                                   class="text-yellow-600 hover:bg-yellow-50 px-3 py-1 rounded-full border border-yellow-600 text-xs font-medium transition duration-150">
                                    Editar
                                </a>
                                <form action="{{ route('proveedores.destroy', $p) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" 
                                        class="text-red-600 hover:bg-red-50 px-3 py-1 rounded-full border border-red-600 text-xs font-medium transition duration-150" 
                                        onclick="return confirm('¿Está seguro de que desea eliminar al proveedor {{ $p->nombre }}?')">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="p-10 text-center text-lg text-gray-500 bg-gray-50/50">
                            No hay proveedores de telefonía registrados.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
