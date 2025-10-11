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
    
    /* Clases de foco para inputs/selects */
    .form-control {
        border-color: #d1d5db; /* gray-300 */
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    .form-control:focus {
        border-color: var(--geincos-primary);
        box-shadow: 0 0 0 3px rgba(123, 83, 254, 0.3); /* Ring de foco */
    }
</style>
@endpush

@section('header', isset($ipTroncal) ? 'Editar IP Troncal' : 'Agregar IP Troncal')
@section('subheader', isset($ipTroncal) ? 'Modifica los detalles de la IP troncal existente.' : 'Registra una nueva dirección IP troncal de proveedor.')

@section('content')
<div class="max-w-xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

    <!-- Contenedor del Formulario (Estilo Tarjeta GEINCOS) -->
    <div class="bg-white p-6 md:p-10 rounded-2xl shadow-3xl border-t-4 border-geincos-primary">

        <h1 class="text-2xl font-bold text-gray-900 mb-8">
            {{ isset($ipTroncal) ? 'Actualizar Registro' : 'Nuevo Registro de IP' }}
        </h1>

        @if ($errors->any())
            {{-- Estilización de errores --}}
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md" role="alert">
                <p class="font-bold mb-2">Se encontraron {{ $errors->count() }} errores:</p>
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ isset($ipTroncal) ? route('ip_troncales.update', $ipTroncal) : route('ip_troncales.store') }}" method="POST" class="space-y-6">
            @csrf
            @if(isset($ipTroncal)) @method('PUT') @endif

            {{-- Campo Proveedor (Select) --}}
            <div>
                <label for="proveedor_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Proveedor <span class="text-red-500">*</span>
                </label>
                <select name="proveedor_id" id="proveedor_id" required
                    class="form-control mt-1 block w-full rounded-lg border-gray-300 shadow-sm transition duration-150 p-3">
                    <option value="">Seleccionar Proveedor</option>
                    @foreach($proveedores as $prov)
                        <option value="{{ $prov->id }}" 
                            @if(isset($ipTroncal) && $ipTroncal->proveedor_id == $prov->id) 
                                selected 
                            @elseif(old('proveedor_id') == $prov->id)
                                selected
                            @endif>
                            {{ $prov->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('proveedor_id')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Campo IP Troncal (Primaria) --}}
            <div>
                <label for="ip_troncal" class="block text-sm font-medium text-gray-700 mb-1">
                    IP Troncal <span class="text-red-500">*</span>
                </label>
                <input type="text" name="ip_troncal" id="ip_troncal" required
                    value="{{ old('ip_troncal', $ipTroncal->ip_troncal ?? '') }}"
                    placeholder="Ej. 192.168.1.1"
                    class="form-control mt-1 block w-full rounded-lg border-gray-300 shadow-sm transition duration-150 p-3">
                @error('ip_troncal')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Campo IP Secundaria --}}
            <div>
                <label for="ip_troncal_secundaria" class="block text-sm font-medium text-gray-700 mb-1">
                    IP Secundaria (Opcional)
                </label>
                <input type="text" name="ip_troncal_secundaria" id="ip_troncal_secundaria"
                    value="{{ old('ip_troncal_secundaria', $ipTroncal->ip_troncal_secundaria ?? '') }}"
                    placeholder="Ej. 10.0.0.5"
                    class="form-control mt-1 block w-full rounded-lg border-gray-300 shadow-sm transition duration-150 p-3">
                @error('ip_troncal_secundaria')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Botones de Acción --}}
            <div class="pt-6 flex justify-end gap-4">
                {{-- Botón Cancelar (Secundario) --}}
                <a href="{{ route('ip_troncales.index') }}" 
                   class="animated-button px-6 py-3 text-sm font-bold rounded-lg text-gray-700 bg-gray-200 hover:bg-gray-300 transition duration-150">
                    Cancelar
                </a>
                
                {{-- Botón de Enviar (Primario) --}}
                <button type="submit" 
                    class="animated-button justify-center bg-geincos-primary text-white px-6 py-3 rounded-lg font-bold text-sm shadow-lg hover:bg-geincos-primary/90 focus:outline-none focus:ring-4 focus:ring-geincos-primary/50 transition">
                    {{ isset($ipTroncal) ? 'Actualizar IP Troncal' : 'Crear IP Troncal' }}
                </button>
            </div>
            
        </form>
    </div>
</div>
@endsection
