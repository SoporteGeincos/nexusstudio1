@extends('layouts.app')

@section('header', 'Gestión de VLANs')
@section('subheader', isset($vlan) ? 'Modificar configuración de VLAN' : 'Registrar nueva VLAN')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <!-- Contenedor principal con estilo de tarjeta -->
    <div class="bg-white p-6 md:p-10 rounded-2xl shadow-xl border-t-4 border-geincos-primary">

        <h1 class="text-3xl font-extrabold text-gray-900 mb-8">
            {{ isset($vlan) ? 'Editar VLAN: ' . $vlan->vlan : 'Crear Nueva VLAN' }}
        </h1>

        <!-- Formulario -->
        <form action="{{ isset($vlan) ? route('vlans.update', $vlan) : route('vlans.store') }}" method="POST" class="space-y-6">
            @csrf
            @if(isset($vlan))
                @method('PUT')
            @endif

            <!-- Campo VLAN ID -->
            <div class="space-y-2">
                <label for="vlan_id" class="block text-sm font-semibold text-gray-700">ID de VLAN</label>
                <input 
                    type="number" 
                    id="vlan_id" 
                    name="vlan" 
                    value="{{ old('vlan', $vlan->vlan ?? '') }}" 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary transition duration-150 shadow-sm"
                    required>
                @error('vlan')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Campo Oficina -->
            <div class="space-y-2">
                <label for="oficina_id" class="block text-sm font-semibold text-gray-700">Oficina Asignada</label>
                <select 
                    id="oficina_id" 
                    name="oficina_id" 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary transition duration-150 shadow-sm appearance-none bg-white"
                    required>
                    <option value="" disabled selected>Seleccione una oficina</option>
                    @foreach($oficinas as $oficina)
                        <option value="{{ $oficina->id }}" {{ (old('oficina_id', $vlan->oficina_id ?? '') == $oficina->id) ? 'selected' : '' }}>
                            {{ $oficina->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('oficina_id')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Campo IP -->
            <div class="space-y-2">
                <label for="ip" class="block text-sm font-semibold text-gray-700">IP Base (Subred)</label>
                <input 
                    type="text" 
                    id="ip" 
                    name="ip" 
                    value="{{ old('ip', $vlan->ip ?? '') }}" 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary transition duration-150 shadow-sm"
                    placeholder="Ej: 192.168.1.0/24"
                    required>
                @error('ip')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Campo DHCP -->
            <div class="space-y-2">
                <label for="dhcp" class="block text-sm font-semibold text-gray-700">Usa DHCP</label>
                <select 
                    id="dhcp" 
                    name="dhcp" 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:ring-geincos-primary focus:border-geincos-primary transition duration-150 shadow-sm appearance-none bg-white"
                    required>
                    <option value="si" {{ (old('dhcp', $vlan->dhcp ?? '') == 'si') ? 'selected' : '' }}>Sí</option>
                    <option value="no" {{ (old('dhcp', $vlan->dhcp ?? '') == 'no') ? 'selected' : '' }}>No</option>
                </select>
                @error('dhcp')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Botones de Acción -->
            <div class="flex gap-4 pt-4">
                <button type="submit" 
                    class="animated-button flex-1 px-6 py-3 font-semibold rounded-full text-white shadow-lg transition duration-150 
                    {{ isset($vlan) ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-geincos-primary hover:bg-geincos-accent' }}">
                    {{ isset($vlan) ? 'Actualizar VLAN' : 'Crear VLAN' }}
                </button>
                
                <a href="{{ route('vlans.index') }}" 
                    class="animated-button flex-1 text-center px-6 py-3 font-semibold rounded-full text-gray-600 border border-gray-300 bg-white hover:bg-gray-100 transition duration-150 shadow-sm">
                    Cancelar
                </a>
            </div>
        </form>

    </div>
</div>
@endsection
