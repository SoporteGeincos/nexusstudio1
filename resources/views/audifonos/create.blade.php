@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">

    <div class="bg-white/95 p-8 md:p-12 rounded-2xl shadow-3xl border-t-4 border-geincos-primary">

        <h1 class="text-3xl font-extrabold text-gray-900 mb-8 border-b pb-4">
            Gestión de Audífonos <span class="text-geincos-primary">/ Agregar Nuevo</span>
        </h1>

        <form action="{{ route('audifonos.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="codigo" class="block text-sm font-medium text-gray-700 mb-1">Código del Audífono:</label>
                <input type="text" name="codigo" id="codigo" placeholder="Ej: 609ADF-001"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-geincos-primary focus:border-geincos-primary"
                       value="{{ old('codigo') }}" required>
            </div>

            <div>
                <label for="audifono_marca_id" class="block text-sm font-medium text-gray-700 mb-1">Marca y Modelo:</label>
                <select name="audifono_marca_id" id="audifono_marca_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">-- Selecciona una Marca y Modelo --</option>
                    @foreach($marcas as $marca)
                        <option value="{{ $marca->id }}" {{ old('audifono_marca_id') == $marca->id ? 'selected' : '' }}>
                            {{ $marca->nombre }} - {{ $marca->modelo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="oficina_id" class="block text-sm font-medium text-gray-700 mb-1">Oficina:</label>
                <select name="oficina_id" id="oficina_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">-- Selecciona una Oficina --</option>
                    @foreach($oficinas as $oficina)
                        <option value="{{ $oficina->id }}" {{ old('oficina_id') == $oficina->id ? 'selected' : '' }}>
                            {{ $oficina->nombre }} - Piso {{ $oficina->piso }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="audifono_estado_id" class="block text-sm font-medium text-gray-700 mb-1">Estado:</label>
                <select name="audifono_estado_id" id="audifono_estado_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">-- Selecciona un Estado --</option>
                    @foreach($estados as $estado)
                        <option value="{{ $estado->id }}" {{ old('audifono_estado_id') == $estado->id ? 'selected' : '' }}>
                            {{ $estado->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
          ///ESTO ES UNA PRUEBA 
            <button type="submit" class="animated-button w-full sm:w-auto px-6 py-3 text-lg font-semibold rounded-full text-white bg-geincos-primary">
                Guardar Audífono
            </button>
        </form>

    </div>
</div>
@endsection
