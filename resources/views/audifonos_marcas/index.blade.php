@extends('layouts.app')

@section('header', 'Marcas de Audífonos')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <a href="{{ route('audifono_marcas.create') }}" class="bg-geincos-primary text-white px-4 py-2 rounded-full inline-block">
            Agregar Marca
        </a>

        @if($marcas->isEmpty())
            <p>No hay marcas registradas.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($marcas as $marca)
                    <div class="bg-white p-6 rounded-xl shadow-3xl space-y-2 text-gray-900">
                        <h2 class="text-xl font-semibold">{{ $marca->nombre }} - {{ $marca->modelo }}</h2>
                        <p><strong>Estado por defecto:</strong> {{ $marca->estado }}</p>
                        <p><strong>Descripción:</strong> {{ $marca->descripcion ?? 'Sin descripción' }}</p>

                        <div class="flex space-x-2 mt-4">
                            <a href="{{ route('audifono_marcas.edit', $marca) }}" class="bg-green-600 text-white px-3 py-1 rounded-full">Editar</a>
                            <form action="{{ route('audifono_marcas.destroy', $marca) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded-full" onclick="return confirm('¿Eliminar marca?')">Eliminar</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
