@extends('layouts.app')

@section('header', 'Gestión de VLANs')
@section('subheader', 'Visualización de la configuración detallada de la VLAN')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <!-- Contenedor principal con estilo de tarjeta -->
    <div class="bg-white p-6 md:p-10 rounded-2xl shadow-xl border-t-4 border-geincos-primary">

        <h1 class="text-3xl font-extrabold text-gray-900 mb-8">
            Detalles de VLAN: <span class="text-geincos-primary">{{ $vlan->vlan }}</span>
        </h1>

        <!-- Contenedor de Detalles (Usando Grid para una mejor organización) -->
        <div class="space-y-4 text-lg">
            
            <div class="grid grid-cols-2 gap-4 border-b border-gray-100 pb-3">
                <p class="font-semibold text-gray-700">ID del Registro:</p>
                <p class="text-gray-900 font-medium">{{ $vlan->id }}</p>
            </div>
            
            <div class="grid grid-cols-2 gap-4 border-b border-gray-100 pb-3">
                <p class="font-semibold text-gray-700">ID de VLAN:</p>
                <p class="text-geincos-accent font-bold">{{ $vlan->vlan }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4 border-b border-gray-100 pb-3">
                <p class="font-semibold text-gray-700">Oficina Asignada:</p>
                <p class="text-gray-900">{{ $vlan->oficina->nombre }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4 border-b border-gray-100 pb-3">
                <p class="font-semibold text-gray-700">IP Base (Subred):</p>
                <p class="text-gray-900">{{ $vlan->ip }}</p>
            </div>
            
            <div class="grid grid-cols-2 gap-4 pt-2">
                <p class="font-semibold text-gray-700">Usa DHCP:</p>
                <p class="text-gray-900">
                    <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $vlan->dhcp == 'si' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $vlan->dhcp == 'si' ? 'Sí' : 'No' }}
                    </span>
                </p>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex gap-4 pt-8 border-t border-gray-200 mt-8">
            <!-- <a href="{{ route('vlans.edit', $vlan) }}"
                class="animated-button flex-1 text-center px-6 py-3 font-semibold rounded-full text-white shadow-lg transition duration-150 bg-yellow-500 hover:bg-yellow-600">
                Editar VLAN
            </a> -->

            <a href="{{ route('vlans.index') }}" 
                class="animated-button flex-1 text-center px-6 py-3 font-semibold rounded-full text-gray-600 border border-gray-300 bg-white hover:bg-gray-100 transition duration-150 shadow-sm">
                Volver a la Lista
            </a>
        </div>

    </div>
</div>
@endsection
