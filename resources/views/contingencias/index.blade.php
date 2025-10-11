@extends('layouts.app')

@section('header', 'Lista de Contingencias')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
        
        <!-- Botón para agregar, con estilo mejorado -->
        <a href="{{ route('contingencias.create') }}" 
                class="animated-button px-6 py-2.5 bg-geincos-primary text-white rounded-full font-semibold text-sm shadow-lg hover:bg-geincos-primary/90 focus:outline-none focus:ring-4 focus:ring-geincos-primary/50 transition">
            Agregar Contingencia
        </a>

        @if($contingencias->isEmpty())
            <div class="p-6 bg-white rounded-xl shadow-md">
                <p class="text-gray-600">No hay contingencias registradas en el sistema.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-8">
                @foreach($contingencias as $contingencia)
                    
                    <!-- Tarjeta de Contingencia con estilo mejorado -->
                    <div class="bg-white p-6 rounded-xl shadow-xl space-y-3 text-gray-800 
                                border-l-4 border-geincos-accent 
                                hover:shadow-2xl transition duration-300 transform hover:scale-[1.01] flex flex-col">
                        
                        <!-- Título y metadatos -->
                        <h2 class="text-xl font-extrabold text-gray-900 mb-2">{{ $contingencia->nombre }}</h2>
                        <p class="text-sm"><strong>Tipo de archivo:</strong> <span class="font-medium text-geincos-accent">{{ $contingencia->tipo_archivo }}</span></p>
                        <p class="text-sm text-gray-600 flex-grow"><strong>Descripción:</strong> {{ $contingencia->descripcion ?? 'Sin descripción' }}</p>

                        {{-- Área de Vista previa --}}
                        <div class="my-4 border border-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                            @if(in_array($contingencia->tipo_archivo, ['pdf']))
                                <!-- Se ajusta la altura para que la tarjeta sea uniforme -->
                                <iframe src="{{ Storage::url($contingencia->archivo) }}" class="w-full h-48 sm:h-56" frameborder="0"></iframe>
                            @elseif(in_array($contingencia->tipo_archivo, ['jpg','jpeg','png','gif']))
                                <img src="{{ Storage::url($contingencia->archivo) }}" alt="{{ $contingencia->nombre }}" 
                                    class="w-full h-48 sm:h-56 object-cover object-center" 
                                    onerror="this.onerror=null;this.src='https://placehold.co/400x224/E5E7EB/4B5563?text=Vista+Previa+No+Disp.';">
                            @else
                                <div class="h-48 sm:h-56 flex flex-col items-center justify-center bg-gray-50 p-4">
                                    <svg class="w-10 h-10 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <a href="{{ Storage::url($contingencia->archivo) }}" target="_blank" 
                                       class="text-geincos-accent font-semibold hover:underline transition duration-150">
                                        Descargar / Ver archivo ({{ $contingencia->tipo_archivo }})
                                    </a>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Botones de Acción (estilo outline/borde) -->
                        <div class="flex space-x-3 pt-4 border-t border-gray-100 mt-auto">
                            <a href="{{ route('contingencias.show', $contingencia) }}" 
                                class="text-blue-600 hover:bg-blue-50 px-3 py-1 rounded-full border border-blue-600 text-sm transition duration-150 font-medium">
                                Ver
                            </a>
                            <a href="{{ route('contingencias.edit', $contingencia) }}" 
                                class="text-green-600 hover:bg-green-50 px-3 py-1 rounded-full border border-green-600 text-sm transition duration-150 font-medium">
                                Editar
                            </a>
                            <form action="{{ route('contingencias.destroy', $contingencia) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                    class="text-red-600 hover:bg-red-50 px-3 py-1 rounded-full border border-red-600 text-sm transition duration-150 font-medium" 
                                    onclick="return confirm('¿Estás seguro de que deseas eliminar la contingencia {{ $contingencia->nombre }}?')">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
