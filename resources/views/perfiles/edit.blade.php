@extends('layouts.app')

@section('header', 'Editar Perfil')

{{-- Definición de estilos reutilizando la paleta de GEINCOS --}}
@push('styles')
<style>
    :root {
        --geincos-primary: #7b53fe; /* Púrpura Vibrante */
        --geincos-accent: #9b7efd; /* Púrpura Más Claro */
    }
    .bg-geincos-primary { background-color: var(--geincos-primary); }
    .bg-geincos-accent { background-color: var(--geincos-accent); }
    .focus\:ring-geincos-primary:focus { --tw-ring-color: var(--geincos-primary); }
    .focus\:border-geincos-primary:focus { border-color: var(--geincos-primary); }
    
    /* Estilo para la tarjeta flotante, copiada del perfil.blade.php */
    .profile-card {
        background: white;
        border-radius: 1.5rem; 
        padding: 2.5rem;
        box-shadow: 0 20px 25px -5px rgba(123, 83, 254, 0.2), 0 8px 10px -6px rgba(123, 83, 254, 0.1);
    }
    
    /* Efecto de botón mejorado, copiado del perfil.blade.php */
    .animated-button {
        transition: background-color 0.2s, transform 0.2s, box-shadow 0.2s;
        font-weight: 600;
        letter-spacing: 0.05em;
    }
    .animated-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto profile-card">
    <h2 class="text-3xl font-extrabold text-gray-900 mb-8 border-b pb-3 text-geincos-primary">
        Actualizar mis Datos
    </h2>
    
    <form action="{{ route('perfil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Campo: Foto de Perfil (con Previsualización) -->
        <div class="mb-8 p-4 border border-gray-100 rounded-xl bg-gray-50 flex flex-col sm:flex-row items-center gap-6">
            <div class="flex-shrink-0">
                <label class="block font-semibold text-gray-700 mb-2">Foto de Perfil Actual</label>
                <img id="profile-photo-preview"
                     src="{{ Auth::user()->profile_photo_url ?? 'https://placehold.co/100x100/9b7efd/ffffff?text=U' }}" 
                     alt="Foto de perfil actual" 
                     class="h-24 w-24 rounded-full object-cover border-2 border-geincos-primary shadow-md">
            </div>
            
            <div class="flex-1 w-full sm:w-auto">
                <label for="profile_photo" class="block font-semibold text-gray-700">Subir Nueva Foto</label>
                <input type="file" name="profile_photo" id="profile_photo" 
                       class="mt-2 block w-full text-sm text-gray-500
                              file:mr-4 file:py-2 file:px-4
                              file:rounded-full file:border-0
                              file:text-sm file:font-semibold
                              file:bg-geincos-accent file:text-white
                              hover:file:bg-geincos-primary transition cursor-pointer">
                @error('profile_photo')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
        
        <!-- Campo: Nombre -->
        <div class="mb-6">
            <label for="name" class="block font-semibold text-gray-700 mb-2">Nombre Completo</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" 
                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-geincos-primary focus:border-geincos-primary p-3 transition">
            @error('name')
                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Campo: Descripción -->
        <div class="mb-8">
            <label for="description" class="block font-semibold text-gray-700 mb-2">Descripción / Rol</label>
            <textarea name="description" id="description" rows="4"
                      class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-geincos-primary focus:border-geincos-primary p-3 transition">{{ old('description', $user->description) }}</textarea>
            @error('description')
                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Botones de Acción -->
        <div class="flex gap-4 pt-4 border-t border-gray-100">
            {{-- Botón de Acción Principal (Púrpura) --}}
            <button type="submit" 
                    class="bg-geincos-primary text-white px-6 py-3 rounded-xl animated-button hover:bg-geincos-accent shadow-lg">
                Actualizar Perfil
            </button>
            
            {{-- Botón de Cancelar (Gris neutro) --}}
            <a href="{{ route('perfil.show') }}" 
               class="flex items-center bg-gray-300 text-gray-800 px-6 py-3 rounded-xl animated-button hover:bg-gray-400 transition shadow-md">
                Cancelar
            </a>
        </div>
    </form>
</div>

<script>
    // Script para la previsualización de la imagen
    document.getElementById('profile_photo').onchange = function (evt) {
        const [file] = evt.target.files
        if (file) {
            document.getElementById('profile-photo-preview').src = URL.createObjectURL(file)
        }
    }
</script>
@endsection
