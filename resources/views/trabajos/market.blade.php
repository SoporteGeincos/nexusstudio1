@extends('layouts.app')

@section('header', 'Marketplace de Trabajos')
@section('subheader', 'Comparte, muestra y vende tus trabajos creativos')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        
        <div>
            <h3 class="text-2xl font-semibold mb-4">Trabajos publicados</h3>
            <div class="mb-4">
                <form method="GET" action="{{ route('trabajos.market') }}" class="flex gap-3 items-end">
                    <div>
                        <label class="text-sm">Categoría</label>
                        <select name="categoria" class="border rounded px-2 py-1">
                            <option value="">Todas</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}" {{ request('categoria') == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-sm">Precio mínimo</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" class="border rounded px-2 py-1" />
                    </div>
                    <div>
                        <label class="text-sm">Precio máximo</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" class="border rounded px-2 py-1" />
                    </div>
                    <div>
                        <label class="text-sm">Ordenar</label>
                        <select name="sort" class="border rounded px-2 py-1">
                            <option value="latest" {{ request('sort')=='latest' ? 'selected' : '' }}>Más recientes</option>
                            <option value="price_asc" {{ request('sort')=='price_asc' ? 'selected' : '' }}>Precio asc</option>
                            <option value="price_desc" {{ request('sort')=='price_desc' ? 'selected' : '' }}>Precio desc</option>
                            <option value="popular" {{ request('sort')=='popular' ? 'selected' : '' }}>Popularidad</option>
                        </select>
                    </div>
                    <div>
                        <button class="px-3 py-1.5 bg-geincos-primary text-white rounded">Filtrar</button>
                    </div>
                </form>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($trabajos as $trabajo)
                    <div class="bg-white rounded-lg shadow">
                        @if($trabajo->imagen_path)
                            <img src="{{ asset('storage/' . $trabajo->imagen_path) }}" alt="{{ $trabajo->titulo }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-100 flex items-center justify-center">Sin imagen</div>
                        @endif
                        <div class="p-4">
                            @if($trabajo->categoria)
                                <div class="text-xs text-geincos-primary font-semibold">{{ $trabajo->categoria->nombre }}</div>
                            @endif
                                <h4 class="font-semibold">{{ $trabajo->titulo }}</h4>
                                <p class="text-sm text-gray-600 mt-2">{{ Str::limit($trabajo->descripcion, 120) }}</p>
                                @if($trabajo->archivo_path)
                                    <p class="mt-2 text-sm"><a href="{{ asset('storage/' . $trabajo->archivo_path) }}" class="text-geincos-primary underline" target="_blank">Descargar archivo</a></p>
                                @endif
                                <div class="mt-4 flex items-center justify-between">
                                    <div class="text-lg font-bold">{{ $trabajo->precio ? '$' . number_format($trabajo->precio, 2) : 'Gratis' }}</div>
                                    <div>
                                        @if($trabajo->disponible)
                                            <form action="{{ route('trabajos.comprar', $trabajo) }}" method="POST">
                                                @csrf
                                                <button class="px-3 py-1.5 bg-green-500 text-white rounded">Comprar</button>
                                            </form>
                                        @else
                                            <span class="px-3 py-1.5 bg-gray-300 text-gray-700 rounded">Vendido</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Comentarios existentes --}}
                                <div class="mt-4">
                                    <h5 class="font-semibold text-sm">Comentarios</h5>
                                    <div class="space-y-2 mt-2">
                                        @foreach($trabajo->comentarios()->latest()->take(5)->get() as $comentario)
                                            <div class="p-2 bg-gray-50 rounded">
                                                <div class="text-sm font-medium">{{ $comentario->user->name ?? 'Usuario' }} <span class="text-xs text-gray-500">· {{ $comentario->created_at->diffForHumans() }}</span></div>
                                                <div class="text-sm text-gray-700">{{ $comentario->comentario }}</div>
                                                @if($comentario->valoracion)
                                                    <div class="text-sm text-yellow-500">Valoración: {{ $comentario->valoracion }} / 5</div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Formulario de comentario (solo autenticados) --}}
                                @auth
                                    <form action="{{ route('trabajos.comentarios.store', $trabajo) }}" method="POST" class="mt-3 space-y-2">
                                        @csrf
                                        <textarea name="comentario" rows="2" class="w-full rounded border-gray-200" placeholder="Escribe un comentario..." required></textarea>
                                        <div class="flex items-center justify-between">
                                            <select name="valoracion" class="border rounded px-2 py-1">
                                                <option value="">Valorar (opcional)</option>
                                                @for($i=1;$i<=5;$i++)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                @endfor
                                            </select>
                                            <button type="submit" class="px-3 py-1.5 bg-geincos-primary text-white rounded">Comentar</button>
                                        </div>
                                    </form>
                                @else
                                    <p class="mt-3 text-sm text-gray-500">Inicia sesión para comentar y valorar.</p>
                                @endauth
                            </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">{{ $trabajos->links() }}</div>
        </div>

    </div>
</div>
@endsection
