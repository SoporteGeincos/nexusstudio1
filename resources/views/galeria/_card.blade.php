<a href="{{ route('trabajos.show', $trabajo) }}" class="block">
    <div class="bg-white rounded-lg shadow interactive-card overflow-hidden hover:shadow-2xl transition">
        @if($trabajo->imagen_path)
            <img src="{{ asset('storage/' . $trabajo->imagen_path) }}" alt="{{ $trabajo->titulo }}" class="w-full h-40 object-cover">
        @else
            <div class="w-full h-40 bg-gray-100 flex items-center justify-center text-gray-400">Sin imagen</div>
        @endif
        <div class="p-4">
            <h3 class="font-semibold text-gray-800">{{ $trabajo->titulo }}</h3>
            @if($trabajo->descripcion)
                <p class="mt-2 text-sm text-gray-600">{{ Str::limit($trabajo->descripcion, 120) }}</p>
            @endif
            @if(!empty($trabajo->archivo_path))
                <p class="mt-2 text-sm"><a href="{{ asset('storage/' . $trabajo->archivo_path) }}" class="text-geincos-primary underline" target="_blank">Descargar archivo</a></p>
            @endif
        </div>
    </div>
</a>
