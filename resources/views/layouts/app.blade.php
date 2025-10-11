<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'GEINCOS') }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'geincos-dark': '#4c5eff',
                        'geincos-primary': '#7b53fe',
                        'geincos-accent': '#C4B5FD',
                        'geincos-electric': '#7b53fe',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        '3xl': '0 35px 60px -15px rgba(0, 0, 0, 0.3)',
                    }
                }
            }
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            scroll-behavior: smooth; 
            background-color: #E7E0FF;
        }
        .geincos-background { 
            background-color: #E7E0FF; 
        }
        .interactive-card { transition: all 0.3s cubic-bezier(0.25,0.8,0.25,1); transform: translateY(0); }
        .interactive-card:hover { 
            box-shadow: 0 10px 20px rgba(98, 0, 255, 1), 0 6px 6px rgba(98, 0, 255, 1);
            transform: translateY(-5px); 
            border-color: #6D28D9; 
        }  
        .animated-button { transition: background-color 0.3s, transform 0.2s, box-shadow 0.3s; }
        .animated-button:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(98, 0, 255, 1); }
        .animated-button:active { transform: translateY(0); }
    </style>
</head>

<body class="geincos-background text-gray-800"> 

<div class="min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="bg-geincos-dark shadow-lg border-b-2 border-[#7b53fe]/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                
                <!-- Logo + Nombre -->
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('img/NexosStudiasinfondo.png') }}" 
                        alt="LS" class="h-20 w-20 object-contain bg-transparent">
                    <span class="text-3xl font-bold tracking-wider text-white">NexosStudia</span>
                </div>

                <!-- Menú -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="text-geincos-accent hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150">Inicio</a>
                    <a href="{{ route('manuales.index') }}" class="text-geincos-accent hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150">Carrito</a>
                    <a href="{{ route('contingencias.index') }}" class="text-geincos-accent hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150">Mis pedidos</a>

                    <div class="relative group">
                        <button class="text-geincos-accent hover:text-white px-3 py-2 rounded-md text-sm font-medium flex items-center gap-1 transition duration-150">
                            --
                            <svg class="w-3 h-3 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg opacity-0 group-hover:opacity-100 invisible group-hover:visible transition-all duration-200 z-50">
                            <a href="{{ route('audifonos.index') }}" class="block px-4 py-2 text-gray-800 hover:bg-geincos-primary/10 transition">---</a>
                            <a href="{{ route('audifono_marcas.index') }}" class="block px-4 py-2 text-gray-800 hover:bg-geincos-primary/10 transition">---</a>
                            <a href="{{ route('audifono_estados.index') }}" class="block px-4 py-2 text-gray-800 hover:bg-geincos-primary/10 transition">---</a>
                        </div>
                    </div>
                    <div class="relative group">
                        <button class="text-geincos-accent hover:text-white px-3 py-2 rounded-md text-sm font-medium flex items-center gap-1 transition duration-150">
                            ----
                            <svg class="w-3 h-3 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg opacity-0 group-hover:opacity-100 invisible group-hover:visible transition-all duration-200 z-50">
                            <a href="{{ route('proveedores.index') }}" class="block px-4 py-2 text-gray-800 hover:bg-geincos-primary/10 transition">Proveedores de Telefonía</a>
                            <a href="{{ route('proveedores_internets.index') }}" class="block px-4 py-2 text-gray-800 hover:bg-geincos-primary/10 transition">Proveedores de Internet</a>
                            <a href="{{ route('vlans.index') }}" class="block px-4 py-2 text-gray-800 hover:bg-geincos-primary/10 transition">VLANs</a>
                            <a href="{{ route('ip_troncales.index') }}" class="block px-4 py-2 text-gray-800 hover:bg-geincos-primary/10 transition">IP Troncales</a>
                            <a href="{{ route('prefijos_operadores.index') }}" class="block px-4 py-2 text-gray-800 hover:bg-geincos-primary/10 transition">Prefijos de Operadores</a>
                       
                        </div>

                    </div>

                    <a href="{{ route('migracion_oficinas.index') }}" class="text-geincos-accent hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150">Migración de Oficinas</a>
                    <a href="{{ route('estados.index') }}" class="text-geincos-accent hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150">Estados</a>

                    <!-- Dropdown de Usuario -->
                    <div class="relative group">
                        <button class="flex items-center gap-2 bg-[#7b53fe] text-white text-sm font-medium py-1.5 px-4 rounded-full animated-button">
                            <img src="{{ Auth::user()->profile_photo_url ?? 'https://via.placeholder.com/30' }}" alt="Foto de perfil" class="h-6 w-6 rounded-full object-cover">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-3 h-3 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div class="absolute right-0 mt-2 w-60 bg-white rounded-lg shadow-lg opacity-0 group-hover:opacity-100 invisible group-hover:visible transition-all duration-200 z-50">
                            <div class="p-4 border-b">
                                <div class="flex items-center gap-3">
                                    <img src="{{ Auth::user()->profile_photo_url ?? 'https://via.placeholder.com/50' }}" alt="Foto de perfil" class="h-12 w-12 rounded-full object-cover">
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                                        <p class="text-sm text-gray-500">{{ Auth::user()->description ?? 'Sin descripción' }}</p>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('perfil.show') }}" class="block px-4 py-2 text-gray-800 hover:bg-geincos-primary/10 transition">Ver Perfil</a>
                            <a href="{{ route('perfil.edit') }}" class="block px-4 py-2 text-gray-800 hover:bg-geincos-primary/10 transition">Editar Perfil</a>
                            <a href="{{ route('perfil.change-password') }}" class="block px-4 py-2 text-gray-800 hover:bg-geincos-primary/10 transition">Cambiar Contraseña</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-gray-800 hover:bg-red-500 hover:text-white transition">Cerrar Sesión</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </nav>

    <!-- HEADER -->
<header class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-extrabold leading-tight text-geincos-primary">
            Bienvenido, {{ Auth::user()->name }}
        </h1>
        <p class="mt-2 text-lg text-[#7b53fe]">
            @yield('subheader', 'Nos alegra tenerte de vuelta en el sistema 👋')
        </p>
    </div>
</header>

    <!-- MAIN -->
    <main class="flex-grow pb-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-geincos-dark text-white py-6 mt-auto shadow-inner hover:shadow-lg transition-shadow duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-sm">
                &copy; {{ date('Y') }} NexosStudia — Haciendo que las cosas sucedan
            </p>
        </div>
    </footer>

</div>

</body>
</html>
