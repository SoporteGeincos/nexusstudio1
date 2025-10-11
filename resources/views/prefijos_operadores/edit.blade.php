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

@section('header', 'Editar Prefijo de Operador')
@section('subheader', 'Modifique los detalles del prefijo telefónico #{{ $prefijos_operador->id }}.')

@section('content')
<div class="max-w-xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

    <!-- Contenedor del Formulario (Estilo Tarjeta GEINCOS) -->
    <div class="bg-white p-6 md:p-10 rounded-2xl shadow-3xl border-t-4 border-geincos-primary">

        <h1 class="text-2xl font-bold text-gray-900 mb-8">
            Editar Prefijo #<span class="text-geincos-primary">{{ $prefijos_operador->id }}</span>
        </h1>

        @if($errors->any())
            {{-- Estilización de errores --}}
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md" role="alert">
                <p class="font-bold mb-2">Se encontraron {{ $errors->count() }} errores:</p>
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('prefijos_operadores.update', $prefijos_operador) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Campo Operador (Select) --}}
            <div>
                <label for="operador_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Operador: <span class="text-red-500">*</span>
                </label>
                <select name="operador_id" id="operador_id" required
                    class="form-control mt-1 block w-full rounded-lg border-gray-300 shadow-sm transition duration-150 p-3">
                    <option value="">Selecciona un operador</option>
                    @foreach($operadores as $operador)
                        {{-- Usar old() para rellenar después de error o valor existente --}}
                        <option value="{{ $operador->id }}" 
                            @if(old('operador_id', $prefijos_operador->operador_id) == $operador->id) selected @endif>
                            {{ $operador->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('operador_id')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Campo Prefijo --}}
            <div>
                <label for="prefijo" class="block text-sm font-medium text-gray-700 mb-1">
                    Prefijo: <span class="text-red-500">*</span>
                </label>
                <input type="text" name="prefijo" id="prefijo" required
                    value="{{ old('prefijo', $prefijos_operador->prefijo) }}"
                    maxlength="11" 
                    placeholder="Ej: 001"
                    class="form-control mt-1 block w-full rounded-lg border-gray-300 shadow-sm transition duration-150 p-3">
                @error('prefijo')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Campo Ejemplo --}}
            <div>
                <label for="ejemplo" class="block text-sm font-medium text-gray-700 mb-1">
                    Ejemplo: <span class="text-red-500">*</span>
                </label>
                <input type="text" name="ejemplo" id="ejemplo" required
                    value="{{ old('ejemplo', $prefijos_operador->ejemplo) }}"
                    maxlength="11" 
                    placeholder="Ej: 00123456789"
                    class="form-control mt-1 block w-full rounded-lg border-gray-300 shadow-sm transition duration-150 p-3">
                @error('ejemplo')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Botones de Acción --}}
            <div class="pt-6 flex justify-end gap-4">
                {{-- Botón Cancelar (Secundario) --}}
                <a href="{{ route('prefijos_operadores.index') }}" 
                   class="animated-button px-6 py-3 text-sm font-bold rounded-lg text-gray-700 bg-gray-200 hover:bg-gray-300 transition duration-150">
                    Cancelar
                </a>

                {{-- Botón de Enviar (Primario) --}}
                <button type="submit" 
                    class="animated-button justify-center bg-geincos-primary text-white px-6 py-3 rounded-lg font-bold text-sm shadow-lg hover:bg-geincos-primary/90 focus:outline-none focus:ring-4 focus:ring-geincos-primary/50 transition">
                    Actualizar Prefijo
                </button>
            </div>
            
        </form>
    </div>
</div>
@endsection
