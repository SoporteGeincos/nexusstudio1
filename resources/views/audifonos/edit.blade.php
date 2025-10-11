@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">

    <div class="bg-white/95 p-8 md:p-12 rounded-2xl shadow-3xl border-t-4 border-geincos-primary">

        <h1 class="text-3xl font-extrabold text-gray-900 mb-8 border-b pb-4">
            Gestión de Audífonos <span class="text-geincos-primary">/ Editar Audífono</span>
        </h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error) 
                        <li>{{ $error }}</li> 
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('audifonos.update', $audifono) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="codigo" class="block text-sm font-medium text-gray-700 mb-1">Código del Audífono:</label>
                <input type="text" name="codigo" id="codigo"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-geincos-primary focus:border-geincos-primary"
                       value="{{ old('codigo', $audifono->codigo) }}" required>
            </div>

            <div>
                <label for="audifono_marca_id" class="block text-sm font-medium text-gray-700 mb-1">Marca y Modelo:</label>
                <select name="audifono_marca_id" id="audifono_marca_id"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-geincos-primary focus:border-geincos-primary"
                        required>
                    <option value="">-- Selecciona una Marca y Modelo --</option>
                    @foreach($marcas as $marca)
                        <option value="{{ $marca->id }}" {{ old('audifono_marca_id', $audifono->audifono_marca_id) == $marca->id ? 'selected' : '' }}>
                            {{ $marca->nombre }} - {{ $marca->modelo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="oficina_id" class="block text-sm font-medium text-gray-700 mb-1">Oficina:</label>
                <select name="oficina_id" id="oficina_id"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-geincos-primary focus:border-geincos-primary"
                        required>
                    <option value="">-- Selecciona una Oficina --</option>
                    @foreach($oficinas as $oficina)
                        <option value="{{ $oficina->id }}" {{ old('oficina_id', $audifono->oficina_id) == $oficina->id ? 'selected' : '' }}>
                            {{ $oficina->nombre }} - Piso {{ $oficina->piso }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="audifono_estado_id" class="block text-sm font-medium text-gray-700 mb-1">Estado:</label>
                <select name="audifono_estado_id" id="audifono_estado_id"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-geincos-primary focus:border-geincos-primary"
                        required>
                    <option value="">-- Selecciona un Estado --</option>
                    @foreach($estados as $estado)
                        <option value="{{ $estado->id }}" {{ old('audifono_estado_id', $audifono->audifono_estado_id) == $estado->id ? 'selected' : '' }}>
                            {{ $estado->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="animated-button w-full sm:w-auto px-6 py-3 text-lg font-semibold rounded-full text-white bg-geincos-primary">
                Actualizar Audífono
            </button>
            <a href="{{ route('audifonos.index') }}" class="inline-block ml-4 px-6 py-3 text-lg font-semibold rounded-full text-white bg-gray-500 hover:bg-gray-600 transition">
                Cancelar
            </a>
        </form>

    </div>
</div>
@endsection
