@extends('layouts.app')

@section('header', 'Gestión de Oficinas / Agregar Nueva')

@section('content')
<div class="max-w-4xl mx-auto py-10">

    <div class="bg-white/95 p-8 md:p-12 rounded-2xl shadow-3xl border-t-4 border-geincos-primary">

        <h1 class="text-3xl font-extrabold text-gray-900 mb-8 border-b pb-4">
            Agregar Oficina <span class="text-geincos-primary">/ Nueva</span>
        </h1>

        <form action="{{ route('migracion_oficinas.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Nombre -->
            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">Nombre:</label>
                <input
                    type="text"
                    name="nombre"
                    id="nombre"
                    required
                    placeholder="Ej: Oficina Central"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary transition duration-150 shadow-sm"
                >
            </div>

            <!-- Estado -->
            <div>
                <label for="estado" class="block text-sm font-medium text-gray-700 mb-1">Estado:</label>
                <input
                    type="text"
                    name="estado"
                    id="estado"
                    required
                    placeholder="Ej: Activa, Pendiente"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary transition duration-150 shadow-sm"
                >
            </div>

            <!-- Descripción -->
            <div>
                <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">Descripción:</label>
                <textarea
                    name="descripcion"
                    id="descripcion"
                    rows="4"
                    placeholder="Opcional: Detalles adicionales de la oficina"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary transition duration-150 shadow-sm"
                ></textarea>
            </div>

            <!-- Piso -->
            <div>
                <label for="piso" class="block text-sm font-medium text-gray-700 mb-1">Piso:</label>
                <input
                    type="number"
                    name="piso"
                    id="piso"
                    required
                    placeholder="Ej: 3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary transition duration-150 shadow-sm"
                >
            </div>

            <!-- Botón Guardar -->
            <button
                type="submit"
                class="animated-button w-full sm:w-auto px-6 py-3 text-lg font-semibold rounded-full text-white bg-geincos-primary hover:bg-geincos-primary/90 shadow-md focus:outline-none focus:ring-4 focus:ring-geincos-primary/50"
            >
                Guardar Oficina
            </button>

        </form>

    </div>
</div>
@endsection
