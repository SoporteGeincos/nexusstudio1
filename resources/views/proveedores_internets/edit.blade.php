@extends('layouts.app')

@section('header', 'Gestión de Proveedores de Internet')
@section('subheader', 'Editando la información de {{ $proveedorInternet->nombre }}.')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-2xl border-t-4 border-geincos-primary">
        
        <h1 class="text-2xl font-extrabold text-gray-900 mb-6">Editar Proveedor de Internet</h1>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-xl font-medium border border-red-300 transition duration-300 shadow-md">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li class="text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

<form action="{{ route('proveedores_internets.update', $proveedorInternet) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div>
                <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-1">Nombre</label>
                <input type="text" id="nombre" name="nombre" 
                       value="{{ old('nombre', $proveedorInternet->nombre) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-accent focus:border-geincos-accent transition duration-150" required>
            </div>

            <!-- Contacto -->
            <div>
                <label for="contacto" class="block text-sm font-semibold text-gray-700 mb-1">Contacto</label>
                <input type="text" id="contacto" name="contacto" 
                       value="{{ old('contacto', $proveedorInternet->contacto) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-accent focus:border-geincos-accent transition duration-150" required>
            </div>

            <!-- Celular principal -->
            <div>
                <label for="celular" class="block text-sm font-semibold text-gray-700 mb-1">Celular Principal</label>
                <input type="text" id="celular" name="celular" 
                       value="{{ old('celular', $proveedorInternet->celular) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-accent focus:border-geincos-accent transition duration-150" required>
            </div>

            <!-- Celulares alternos (Dinámicos) -->
            <div class="border border-gray-200 p-4 rounded-lg bg-gray-50">
                <label class="block text-sm font-bold text-gray-700 mb-3">Celulares Alternos (opcional)</label>
                <div id="celulares-wrapper" class="space-y-3">
                    @php
                        $celulares = is_array($proveedorInternet->celulares_alternos) 
                            ? $proveedorInternet->celulares_alternos 
                            : ($proveedorInternet->celulares_alternos ? json_decode($proveedorInternet->celulares_alternos, true) : []);
                    @endphp

                    @if(count($celulares) > 0)
                        @foreach($celulares as $cel)
                            <input type="text" name="celulares_alternos[]" value="{{ $cel }}" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-accent focus:border-geincos-accent transition duration-150">
                        @endforeach
                    @else
                        <input type="text" name="celulares_alternos[]" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-accent focus:border-geincos-accent transition duration-150" 
                               placeholder="Ej: 555-1234-567">
                    @endif
                </div>
                <button type="button" onclick="addCelular()" 
                        class="mt-4 px-4 py-2 bg-geincos-primary text-white text-sm font-semibold rounded-full hover:bg-geincos-electric transition duration-150 shadow-md">
                    + Agregar Celular
                </button>
            </div>

            <!-- Correo principal -->
            <div>
                <label for="correo" class="block text-sm font-semibold text-gray-700 mb-1">Correo Principal</label>
                <input type="email" id="correo" name="correo" 
                       value="{{ old('correo', $proveedorInternet->correo) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-accent focus:border-geincos-accent transition duration-150" required>
            </div>

            <!-- Correos alternos (Dinámicos) -->
            <div class="border border-gray-200 p-4 rounded-lg bg-gray-50">
                <label class="block text-sm font-bold text-gray-700 mb-3">Correos Alternos (opcional)</label>
                <div id="correos-wrapper" class="space-y-3">
                    @php
                        $correos = is_array($proveedorInternet->correos_alternos) 
                            ? $proveedorInternet->correos_alternos 
                            : ($proveedorInternet->correos_alternos ? json_decode($proveedorInternet->correos_alternos, true) : []);
                    @endphp

                    @if(count($correos) > 0)
                        @foreach($correos as $correo)
                            <input type="email" name="correos_alternos[]" value="{{ $correo }}" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-accent focus:border-geincos-accent transition duration-150">
                        @endforeach
                    @else
                        <input type="email" name="correos_alternos[]" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-accent focus:border-geincos-accent transition duration-150" 
                               placeholder="Ej: correo.alterno@dominio.com">
                    @endif
                </div>
                <button type="button" onclick="addCorreo()" 
                        class="mt-4 px-4 py-2 bg-geincos-primary text-white text-sm font-semibold rounded-full hover:bg-geincos-electric transition duration-150 shadow-md">
                    + Agregar Correo
                </button>
            </div>

            <!-- Botones de acción -->
            <div class="pt-4 flex items-center space-x-4">
                <button type="submit" 
                        class="px-6 py-2.5 bg-geincos-accent hover:bg-geincos-primary text-white rounded-full font-semibold shadow-lg transition duration-150 transform hover:scale-[1.02] focus:outline-none focus:ring-4 focus:ring-geincos-accent/50">
                    Actualizar Proveedor
                </button>
                <a href="{{ route('proveedores_internets.index') }}" 
                   class="text-gray-600 hover:text-geincos-primary font-medium transition duration-150">
                   Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function addCelular() {
    const wrapper = document.getElementById('celulares-wrapper');
    const input = document.createElement('input');
    input.type = 'text';
    input.name = 'celulares_alternos[]';
    input.className = 'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-accent focus:border-geincos-accent transition duration-150';
    input.placeholder = 'Ej: 555-1234-567';
    wrapper.appendChild(input);
}

function addCorreo() {
    const wrapper = document.getElementById('correos-wrapper');
    const input = document.createElement('input');
    input.type = 'email';
    input.name = 'correos_alternos[]';
    input.className = 'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-geincos-accent focus:border-geincos-accent transition duration-150';
    input.placeholder = 'Ej: correo.alterno@dominio.com';
    wrapper.appendChild(input);
}
</script>
@endsection
