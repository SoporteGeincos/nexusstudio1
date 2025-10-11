@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <div class="bg-white/95 p-8 md:p-12 rounded-2xl shadow-3xl border-t-4 border-geincos-primary">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-8 border-b pb-4">
            Gestión de Marcas <span class="text-geincos-primary">/ Agregar Nueva</span>
        </h1>

        <form action="{{ route('audifono_marcas.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">Marca:</label>
                <input type="text" name="nombre" id="nombre" required placeholder="Ej: TEROS"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary shadow-sm">
            </div>

            <div>
                <label for="modelo" class="block text-sm font-medium text-gray-700 mb-1">Modelo:</label>
                <input type="text" name="modelo" id="modelo" required placeholder="Ej: TE-N36"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary shadow-sm">
            </div>

            <div>
                <label for="estado" class="block text-sm font-medium text-gray-700 mb-1">Estado por defecto:</label>
                <input type="text" name="estado" id="estado" required placeholder="Ej: Nuevo"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary shadow-sm">
            </div>

            <div>
                <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">Descripción:</label>
                <textarea name="descripcion" id="descripcion" rows="3" placeholder="Descripción opcional"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary shadow-sm"></textarea>
            </div>

            <button type="submit" class="animated-button w-full sm:w-auto px-6 py-3 text-lg font-semibold rounded-full text-white bg-geincos-primary hover:bg-geincos-primary/90 shadow-md">
                Guardar Marca
            </button>
        </form>
    </div>
</div>
@endsection
