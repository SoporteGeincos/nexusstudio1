@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <div class="bg-white/95 p-8 md:p-12 rounded-2xl shadow-3xl border-t-4 border-geincos-primary">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-8 border-b pb-4">
            Gestión de Marcas <span class="text-geincos-primary">/ Editar {{ $audifonoMarca->nombre }}</span>
        </h1>

        <form action="{{ route('audifono_marcas.update', $audifonoMarca) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">Marca:</label>
                <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $audifonoMarca->nombre) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary shadow-sm">
            </div>

            <div>
                <label for="modelo" class="block text-sm font-medium text-gray-700 mb-1">Modelo:</label>
                <input type="text" name="modelo" id="modelo" value="{{ old('modelo', $audifonoMarca->modelo) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary shadow-sm">
            </div>

            <div>
                <label for="estado" class="block text-sm font-medium text-gray-700 mb-1">Estado por defecto:</label>
                <input type="text" name="estado" id="estado" value="{{ old('estado', $audifonoMarca->estado) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary shadow-sm">
            </div>

            <div>
                <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">Descripción:</label>
                <textarea name="descripcion" id="descripcion" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary shadow-sm">{{ old('descripcion', $audifonoMarca->descripcion) }}</textarea>
            </div>

            <button type="submit" class="animated-button w-full sm:w-auto px-6 py-3 text-lg font-semibold rounded-full text-white bg-geincos-primary hover:bg-geincos-primary/90 shadow-md">
                Actualizar Marca
            </button>
        </form>
    </div>
</div>
@endsection
