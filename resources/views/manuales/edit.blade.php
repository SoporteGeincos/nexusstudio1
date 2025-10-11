@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-10">

        <div class="bg-white/95 p-8 md:p-12 rounded-2xl shadow-3xl border-t-4 border-geincos-primary">
            
            <h1 class="text-3xl font-extrabold text-gray-900 mb-8 border-b pb-4">
                Gestión de Manuales <span class="text-geincos-primary">/ Editar Manual</span>
            </h1>

            <form action="{{ route('manuales.update', $manual) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                
                <!-- Campo Nombre -->
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">Nombre del Manual:</label>
                    <input 
                        type="text" 
                        name="nombre" 
                        id="nombre" 
                        required 
                        value="{{ old('nombre', $manual->nombre) }}"
                        placeholder="Ej: Manual de Políticas de Cobranza Q3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary transition duration-150 shadow-sm"
                    >
                </div>

                <!-- Campo Archivo -->
                <div>
                    <label for="archivo" class="block text-sm font-medium text-gray-700 mb-1">Archivo (PDF, DOCX, etc.):</label>
                    @if($manual->archivo)
                        <p class="mb-2 text-gray-600 text-sm">
                            Archivo actual: 
                            <a href="{{ asset('storage/'.$manual->archivo) }}" target="_blank" class="text-geincos-primary underline">
                                {{ basename($manual->archivo) }}
                            </a>
                        </p>
                    @endif
                    <input 
                        type="file" 
                        name="archivo" 
                        id="archivo" 
                        class="block w-full text-sm text-gray-500
                               file:mr-4 file:py-2 file:px-4
                               file:rounded-full file:border-0
                               file:text-sm file:font-semibold
                               file:bg-geincos-primary/10 file:text-geincos-primary
                               hover:file:bg-geincos-primary/20
                               transition duration-150"
                    >
                    <p class="text-gray-400 text-sm mt-1">Si no subes un nuevo archivo, se conservará el actual.</p>
                </div>

                <!-- Campo Descripción -->
                <div>
                    <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">Descripción Detallada:</label>
                    <textarea 
                        name="descripcion" 
                        id="descripcion" 
                        rows="4"
                        placeholder="Breve resumen del contenido y la aplicabilidad de este manual."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary transition duration-150 shadow-sm"
                    >{{ old('descripcion', $manual->descripcion) }}</textarea>
                </div>

                <!-- Botón de Guardar con Animación GEINCOS -->
                <button 
                    type="submit"
                    class="animated-button w-full sm:w-auto px-6 py-3 text-lg font-semibold rounded-full text-white bg-geincos-primary hover:bg-geincos-primary/90 shadow-md focus:outline-none focus:ring-4 focus:ring-geincos-primary/50"
                >
                    Actualizar Manual
                </button>
            </form>
            
        </div>
    </div>
@endsection
