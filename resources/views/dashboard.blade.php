<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard
        </h2>
        <h1>Vista cargada correctamente</h1>

    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-6 bg-blue-500 text-white rounded-lg shadow">
                    <h3 class="text-lg font-semibold">Audífonos</h3>
                    <p class="text-2xl">{{ $totalAudifonos }}</p>
                </div>
                <div class="p-6 bg-green-500 text-white rounded-lg shadow">
                    <h3 class="text-lg font-semibold">Marcas</h3>
                    <p class="text-2xl">{{ $totalMarcas }}</p>
                </div>
                <div class="p-6 bg-yellow-500 text-white rounded-lg shadow">
                    <h3 class="text-lg font-semibold">Estados</h3>
                    <p class="text-2xl">{{ $totalEstados }}</p>
                </div>
                <div class="p-6 bg-purple-500 text-white rounded-lg shadow">
                    <h3 class="text-lg font-semibold">IPs Troncales</h3>
                    <p class="text-2xl">{{ $totalIpTroncales }}</p>
                </div>
                <div class="p-6 bg-pink-500 text-white rounded-lg shadow">
                    <h3 class="text-lg font-semibold">Manuales</h3>
                    <p class="text-2xl">{{ $totalManuales }}</p>
                </div>
                <div class="p-6 bg-indigo-500 text-white rounded-lg shadow">
                    <h3 class="text-lg font-semibold">Migraciones</h3>
                    <p class="text-2xl">{{ $totalMigraciones }}</p>
                </div>
                <div class="p-6 bg-red-500 text-white rounded-lg shadow">
                    <h3 class="text-lg font-semibold">Prefijos</h3>
                    <p class="text-2xl">{{ $totalPrefijos }}</p>
                </div>
                <div class="p-6 bg-teal-500 text-white rounded-lg shadow">
                    <h3 class="text-lg font-semibold">Proveedores</h3>
                    <p class="text-2xl">{{ $totalProveedores }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

