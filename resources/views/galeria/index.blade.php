@php
    // Asegurarse de que $trabajos siempre esté definido cuando se incluya desde el layout
    $trabajos = isset($trabajos) ? $trabajos : collect();
@endphp

<div class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($trabajos as $trabajo)
        @include('galeria._card', ['trabajo' => $trabajo])
    @empty
        <div class="col-span-full text-center text-gray-600">No hay trabajos para mostrar.</div>
    @endforelse
</div>
