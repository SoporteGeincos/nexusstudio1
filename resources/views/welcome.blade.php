<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'GEINCOS') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Definición de la paleta de GEINCOS con el nuevo color púrpura (#7b53fe) */
        :root {
            --geincos-dark-blue: #3503db;
            /* Nuevo Fondo principal (Púrpura Vibrante) */
            --geincos-light-blue: #9b7efd;
            /* Nuevo Color de acento (Púrpura Más Claro) */
            --geincos-wave-color: #ffffff22;
            /* Color de los puntos de la ola (transparente) */
            --geincos-dark-shadow: #5a3ed1;
            /* Tono más oscuro para el rastro de la animación */
        }

        .bg-geincos-dark-blue {
            background-color: var(--geincos-dark-blue);
        }

        .text-geincos-light-blue {
            color: var(--geincos-light-blue);
        }

        /* Clase para un efecto hover sutil en tarjetas/botones */
        .interactive-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
        }

        /* Aseguramos que el canvas de fondo cubra todo */
        #wave-bg-canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            /* Detrás del contenido */
        }
    </style>
</head>

<body class="bg-geincos-dark-blue text-white flex flex-col min-h-screen font-sans">

    <!-- Canvas de fondo para la animación de onda de puntos -->
    <canvas id="wave-bg-canvas"></canvas>

    <!-- Contenido principal y Header (z-10 para estar sobre el canvas) -->
    <div class="relative z-10 w-full flex-1 flex flex-col">

        <!-- Header / Navegación -->
        <header class="w-full max-w-6xl mx-auto py-6 px-6 sm:px-8 flex justify-between items-center">

            <!-- Logo GEINCOS -->
            <div class="flex items-center space-x-3">
                <img src="{{ asset('img/NexosStudiasinfondo.png') }}" alt="Logo " class="h-20 w-auto">
                <span class="text-2xl font-extrabold tracking-widest hidden sm:inline">Galeria Virtual </span>
            </div>

            <!-- Menú de Navegación -->
            <nav class="hidden md:flex space-x-8 font-medium">
                <a href="#" class="hover:text-geincos-light-blue transition">Home</a>
                <a href="#" class="hover:text-geincos-light-blue transition">Services</a>
                <a href="#" class="hover:text-geincos-light-blue transition">About</a>
                <a href="#" class="hover:text-geincos-light-blue transition">Contact</a>
            </nav>

            <!-- Botones de Auth o Menú Hamburguesa (Móvil) -->
            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                @auth
                <a href="{{ url('/dashboard') }}" class="px-5 py-2 text-sm font-semibold rounded-full bg-geincos-light-blue hover:bg-white hover:text-geincos-dark-blue transition shadow-lg">Dashboard</a>
                @else
                <a href="{{ route('login') }}" class="px-5 py-2 text-sm font-semibold rounded-full border border-white hover:bg-white hover:text-geincos-dark-blue transition">Log in</a>
                @if (Route::has('register'))
                <a href="{{ route('register') }}" class="hidden lg:inline-block px-5 py-2 text-sm font-semibold rounded-full bg-geincos-light-blue hover:bg-white hover:text-geincos-dark-blue transition">Register</a>
                @endif
                @endauth
                @endif
                {{-- Icono de menú (Solo para móvil) --}}
                <button class="md:hidden text-2xl">
                    &#9776;
                </button>
            </div>
        </header>

        <!-- Sección Principal de Bienvenida (Centrado Verticalmente) -->
        <main class="flex-1 flex items-center justify-center py-16 px-4 sm:px-8">
            <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

                <!-- Columna de Texto -->
                <div class="text-center lg:text-left">
                    <h1 class="text-6xl sm:text-7xl font-extrabold mb-6 leading-tight">
                        ¡Bienvenido <br> a NexosStudia!
                    </h1>
                    <p class="mb-8 text-xl text-gray-300 max-w-lg lg:max-w-none mx-auto lg:mx-0">
                        Marketplace Estudiantil”, cuyo propósito es ofrecer un espacio digital para que los estudiantes publiquen, promocionen y vendan sus trabajos creativos o técnicos de forma profesional. </p>
                    <p class="mb-8 text-xl text-gray-300 max-w-lg lg:max-w-none mx-auto lg:mx-0">
                        También puedes visitar nuestra página web para encontrar más información:
                    </p>
                    <a href="https://geincos.com/" class="inline-block px-8 py-3 bg-geincos-dark-blue text-white font-bold rounded-lg hover:bg-geincos-light-blue hover:text-geincos-dark-blue transition duration-300 shadow-xl">
                        CLIC AQUÍ
                    </a>
                </div>

                <!-- Columna de Imagen -->
                <div class="flex items-center justify-center">
    <video autoplay loop muted playsinline
        class="w-4/5 max-w-sm lg:max-w-md h-auto opacity-90 hover:opacity-100 transition duration-500 rounded-xl shadow-2xl p-4 bg-white/10"
        style="filter: drop-shadow(0 0 50px rgba(0, 0, 0, 0.5));">
        <source src="{{ asset('img/NexosVideo.mp4') }}" type="video/mp4">
        Tu navegador no soporta la reproducción de video.
    </video>
</div>

            </div>
        </main>

        <!-- Footer -->
        <footer class="w-full py-4 text-center text-sm text-gray-400">
            &copy; {{ date('Y') }} {{ config('app.name', 'GEINCOS') }}. Todos los derechos reservados.
        </footer>

    </div>

    <!-- Script de Animación de Onda de Puntos -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const canvas = document.getElementById('wave-bg-canvas');
            if (!canvas) return;

            const ctx = canvas.getContext('2d');
            let width, height;
            let particles = [];
            const particleCount = 1000;
            const waveDensity = 0.05;
            let time = 0;

            function resizeCanvas() {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
                particles = [];
                createParticles();
            }

            class Particle {
                constructor(index) {
                    this.index = index;
                    this.initialX = Math.random() * width;
                    this.initialY = Math.random() * height;
                    this.radius = Math.random() * 0.5 + 0.5;
                    this.color = 'var(--geincos-wave-color)';
                }

                calculateY(t) {
                    const normalizedX = this.initialX / width;
                    const sineWave = Math.sin(normalizedX * Math.PI * 4 + t);
                    const verticalOffset = Math.sin(this.initialY * waveDensity + t * 0.5);
                    return this.initialY + (sineWave * 15) + (verticalOffset * 20);
                }

                draw() {
                    this.y = this.calculateY(time);

                    ctx.beginPath();
                    ctx.arc(this.initialX, this.y, this.radius, 0, Math.PI * 2, false);
                    ctx.fillStyle = this.color;
                    ctx.fill();
                }
            }

            function createParticles() {
                for (let i = 0; i < particleCount; i++) {
                    particles.push(new Particle(i));
                }
            }

            function animate() {
                // Borra el frame anterior con un rastro transparente del nuevo color púrpura oscuro
                ctx.fillStyle = 'rgba(123, 83, 254, 0.1)'; // rgba del #7b53fe con 0.1 de opacidad
                ctx.fillRect(0, 0, width, height);

                time += 0.02;
                particles.forEach(p => p.draw());

                requestAnimationFrame(animate);
            }

            window.addEventListener('resize', resizeCanvas);
            resizeCanvas();
            animate();
        });
    </script>

</body>

</html>