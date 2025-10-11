@extends('layouts.app')

@section('header', 'Detalle de la Contingencia')
@section('subheader', 'Visualiza la información completa de la contingencia seleccionada.')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white text-gray-900 p-6 rounded-xl shadow-3xl space-y-4">
            
            <div>
                <h2 class="text-lg font-semibold text-gray-700">Nombre:</h2>
                <p class="mt-1 text-gray-900">{{ $contingencia->nombre }}</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-700">Tipo de archivo:</h2>
                <p class="mt-1 text-gray-900">{{ $contingencia->tipo_archivo }}</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-700">Descripción:</h2>
                <p class="mt-1 text-gray-900">{{ $contingencia->descripcion ?? 'Sin descripción' }}</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-700">Archivo:</h2>
                <a href="{{ Storage::url($contingencia->archivo) }}" target="_blank" class="text-geincos-primary hover:underline">
                    Ver archivo
                </a>
            </div>

            <div class="flex justify-end mt-4">
                <a href="{{ route('contingencias.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded-full hover:bg-gray-500 transition">
                    Volver
                </a>
            </div>

        </div>

    </div>
</div>
@endsection
