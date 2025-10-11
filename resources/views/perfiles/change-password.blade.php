@extends('layouts.app')

@section('header', 'Gestión de Perfil')
@section('subheader', 'Actualiza tu contraseña de acceso para mantener la seguridad de tu cuenta.')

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
 
 /* Estilo para la tarjeta flotante */
 .profile-card {
  background: white;
  border-radius: 1.5rem; 
  padding: 2.5rem;
  box-shadow: 0 20px 25px -5px rgba(123, 83, 254, 0.2), 0 8px 10px -6px rgba(123, 83, 254, 0.1);
 }
 
 /* Efecto de botón mejorado */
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
<div class="max-w-xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    
    <div class="profile-card border-t-4 border-geincos-primary">
        
        <h2 class="text-3xl font-extrabold text-gray-900 mb-8 border-b pb-4 text-geincos-primary flex items-center">
            <svg class="w-8 h-8 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2v5a2 2 0 01-2 2H9a2 2 0 01-2-2V9a2 2 0 012-2h6zm0 0V5a2 2 0 00-2-2H9a2 2 0 00-2 2v2m6 0h.01M10 12h4"></path>
            </svg>
            Actualizar Contraseña
        </h2>
        
        <!-- Mensaje de Éxito -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-800 rounded-lg shadow-sm font-medium">
                <div class="flex items-center">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Mensajes de Error de Validación -->
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-lg shadow-sm">
                <p class="font-medium mb-2">¡Ocurrió un error!</p>
                <ul class="list-disc list-inside text-sm ml-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('perfil.update-password') }}" method="POST">
            @csrf

            <!-- Sección de Contraseñas -->
            <div class="space-y-6">
                <!-- Campo: Contraseña Actual -->
                <div>
                    <label for="current_password" class="block font-semibold text-gray-700 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-geincos-primary/80" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v3h8z" /></svg>
                        Contraseña Actual
                    </label>
                    <input type="password" name="current_password" id="current_password" required
                        class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm focus:ring-geincos-primary focus:border-geincos-primary p-3 transition">
                </div>

                <!-- Campo: Nueva Contraseña -->
                <div>
                    <label for="password" class="block font-semibold text-gray-700 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-geincos-primary/80" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2v5a2 2 0 01-2 2H9a2 2 0 01-2-2V9a2 2 0 012-2h6zm0 0V5a2 2 0 00-2-2H9a2 2 0 00-2 2v2m6 0h.01" /></svg>
                        Nueva Contraseña
                    </label>
                    <input type="password" name="password" id="password" required
                        class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm focus:ring-geincos-primary focus:border-geincos-primary p-3 transition">
                </div>

                <!-- Campo: Confirmar Nueva Contraseña -->
                <div>
                    <label for="password_confirmation" class="block font-semibold text-gray-700 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-geincos-primary/80" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H9a2 2 0 00-2 2v2m0 0v10a2 2 0 002 2h8a2 2 0 002-2V9H7z" /></svg>
                        Confirmar Nueva Contraseña
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm focus:ring-geincos-primary focus:border-geincos-primary p-3 transition">
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gray-100 mt-8">
                {{-- Botón de Acción Principal (Púrpura) --}}
                <button type="submit" 
                    class="animated-button flex-1 text-center bg-geincos-primary text-white px-6 py-3 rounded-xl hover:bg-geincos-accent shadow-lg text-lg">
                    Actualizar Contraseña
                </button>
                
                {{-- Botón de Cancelar (Gris neutro) --}}
                <a href="{{ route('perfil.show') }}" 
                   class="animated-button flex-1 text-center bg-gray-300 text-gray-800 px-6 py-3 rounded-xl hover:bg-gray-400 transition shadow-md text-lg">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
