@extends('layouts.app')

@section('header', $trabajo->titulo)
@section('subheader', $trabajo->descripcion ?? '')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow p-6">
            @if($trabajo->imagen_path)
                <img src="{{ asset('storage/' . $trabajo->imagen_path) }}" alt="{{ $trabajo->titulo }}" class="w-full h-64 object-cover rounded">
            @endif

            <div class="mt-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold">{{ $trabajo->titulo }}</h2>
                        <p class="text-sm text-gray-600">Publicado por: {{ $trabajo->user->name ?? 'Usuario' }}</p>
                    </div>
                    <div class="text-lg font-semibold">{{ $trabajo->precio ? '$' . number_format($trabajo->precio,2) : 'Gratis' }}</div>
                </div>

                @if($trabajo->archivo_path)
                    <div class="mt-4">
                        <a href="{{ asset('storage/' . $trabajo->archivo_path) }}" class="text-geincos-primary underline" target="_blank">Descargar archivo</a>
                    </div>
                @endif

                <div class="mt-6">
                    <h3 class="font-semibold">Comentarios y valoraciones</h3>
                    <div class="space-y-4 mt-3">
                        @forelse($trabajo->comentarios as $comentario)
                            <div class="p-3 bg-gray-50 rounded">
                                <div class="flex items-center justify-between">
                                    <div class="font-medium">{{ $comentario->user->name ?? 'Usuario' }}</div>
                                    <div class="text-sm text-gray-500">{{ $comentario->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="mt-2">{{ $comentario->comentario }}</div>
                                @if($comentario->valoracion)
                                    <div class="text-yellow-500">Valoración: {{ $comentario->valoracion }} / 5</div>
                                @endif
                            </div>
                        @empty
                            <div class="text-gray-500">Aún no hay comentarios. Sé el primero en comentar.</div>
                        @endforelse
                    </div>
                </div>

                @auth
                    <div class="mt-6">
                        <form action="{{ route('trabajos.comentarios.store', $trabajo) }}" method="POST">
                            @csrf
                            <textarea name="comentario" rows="3" class="w-full border rounded p-2" placeholder="Escribe tu comentario" required></textarea>
                            <div class="mt-2 flex items-center justify-between">
                                <select name="valoracion" class="border rounded px-2 py-1">
                                    <option value="">Valorar (opcional)</option>
                                    @for($i=1;$i<=5;$i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                                <button class="px-4 py-2 bg-geincos-primary text-white rounded">Enviar comentario</button>
                            </div>
                        </form>
                    </div>
                @else
                    <p class="mt-4">Inicia sesión para comentar.</p>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
