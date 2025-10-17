@extends('layouts.app')

@section('header', 'Publicar un nuevo trabajo')
@section('subheader', 'Comparte y vende tu trabajo creativo')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-semibold mb-4">Publicar un nuevo trabajo</h2>

            @if(session('success'))
                <div class="p-3 bg-green-100 text-green-700 rounded mb-4">{{ session('success') }}</div>
            @endif

            <form action="{{ route('trabajos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Título</label>
                    <input type="text" name="titulo" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Descripción</label>
                    <textarea name="descripcion" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Categoría</label>
                    <select name="categoria_id" class="mt-1 block w-48 rounded-md border-gray-300">
                        <option value="">Seleccionar categoría</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Imagen</label>
                    <input type="file" name="imagen" accept="image/*" class="mt-1 block w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Archivo (opcional) - .pdf .docx .xlsx .zip</label>
                    <input type="file" name="archivo" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip,.rar,.txt" class="mt-1 block w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Precio (USD)</label>
                    <input type="number" name="precio" step="0.01" min="0" class="mt-1 block w-40 rounded-md border-gray-300 shadow-sm" />
                </div>
                <div class="flex items-center gap-3">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="disponible" value="1" checked class="form-checkbox" />
                        <span class="ml-2">Disponible para comprar</span>
                    </label>
                </div>

                <div>
                    <button type="submit" class="px-4 py-2 bg-geincos-primary text-white rounded">Publicar</button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
