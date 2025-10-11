<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GEINCOS - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-geincos-primary min-h-screen flex items-center justify-center relative">

    <!-- Fondo animado -->
    <canvas id="bg-canvas" class="fixed inset-0 w-full h-full z-0"></canvas>

    <!-- Contenedor principal -->
    <div class="relative z-10 w-full sm:max-w-2xl p-16 bg-white rounded-3xl shadow-2xl border-4 border-geincos-accent">

        <!-- Branding -->
        <div class="flex flex-col items-center mb-12">
            <img src="{{ asset('img/NexosStudia.png') }}" alt="Logo GEINCOS" class="h-28 w-28 mb-6 rounded-full shadow-lg">
            <h2 class="text-5xl font-extrabold text-geincos-accent tracking-widest"> Galeria Virtual</h2>
            <p class="text-lg text-gray-500 mt-2">Inicia sesión para continuar</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-6 text-geincos-accent">
                {{ session('status') }}
            </div>
        @endif

        <!-- Formulario Login -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-8">
                <label for="email" class="block font-semibold text-gray-700 mb-2">Correo Electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="block w-full rounded-lg border border-gray-300 bg-white text-gray-700 placeholder-gray-400 px-4 py-2 focus:border-geincos-electric focus:ring-geincos-electric transition duration-150">
                @error('email')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-8">
                <label for="password" class="block font-semibold text-gray-700 mb-2">Contraseña</label>
                <input id="password" type="password" name="password" required
                    class="block w-full rounded-lg border border-gray-300 bg-white text-gray-700 placeholder-gray-400 px-4 py-2 focus:border-geincos-electric focus:ring-geincos-electric transition duration-150">
                @error('password')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="mb-10">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 bg-white text-geincos-accent shadow-sm focus:ring-geincos-accent transition duration-150">
                    <span class="ml-2 text-gray-700 text-sm">Recuérdame</span>
                </label>
            </div>

            <!-- Botones -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                
                <!-- Olvidaste contraseña -->
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-geincos-accent hover:text-geincos-electric underline transition duration-150">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif

                <div class="flex gap-4 mt-4 sm:mt-0">
                    <!-- Botón Regresar -->
                    <a href="{{ url('/') }}" 
                       class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-8 py-4 rounded-full font-bold uppercase text-lg shadow-lg transition duration-200">
                        Regresar
                    </a>

                    <!-- Botón Ingresar -->
                    <button type="submit"
                        class="bg-[#7b53fe] hover:bg-[#6a45e0] text-white px-10 py-4 rounded-full font-bold uppercase text-lg shadow-lg transition duration-200">
                        Ingresar
                    </button>
                </div>
            </div>

        </form>
    </div>

    <!-- Fondo animado partículas -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const canvas = document.getElementById('bg-canvas');
            const ctx = canvas.getContext('2d');
            let width, height;
            let particles = [];
            const particleCount = 100;
            const colors = ['#C4B5FD', '#FFFFFF', '#7b53fe'];
            const bgColorRgba = 'rgba(109, 40, 217, 0.1)';

            function resizeCanvas() {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            }

            class Particle {
                constructor() {
                    this.x = Math.random() * width;
                    this.y = Math.random() * height;
                    this.radius = Math.random() * 2 + 1;
                    this.color = colors[Math.floor(Math.random() * colors.length)];
                    this.velocity = {
                        x: (Math.random() - 0.5) * 0.2,
                        y: (Math.random() - 0.5) * 0.2
                    };
                }
                draw() {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2, false);
                    ctx.fillStyle = this.color;
                    ctx.fill();
                }
                update() {
                    this.x += this.velocity.x;
                    this.y += this.velocity.y;
                    if (this.x < 0) this.x = width;
                    if (this.x > width) this.x = 0;
                    if (this.y < 0) this.y = height;
                    if (this.y > height) this.y = 0;
                    this.draw();
                }
            }

            function createParticles() {
                for (let i = 0; i < particleCount; i++) particles.push(new Particle());
            }

            function animate() {
                ctx.fillStyle = bgColorRgba;
                ctx.fillRect(0, 0, width, height);
                particles.forEach(p => p.update());
                requestAnimationFrame(animate);
            }

            window.addEventListener('resize', resizeCanvas);
            resizeCanvas();
            createParticles();
            animate();
        });
    </script>
</body>

</html>
