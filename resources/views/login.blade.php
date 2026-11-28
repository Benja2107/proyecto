<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · Inventario del Pañol UCSC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@400;500;700&family=Montserrat:wght@600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Ubuntu', system-ui, sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4 py-10">

    <main class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl border-t-[6px] border-[#D6092C] overflow-hidden">

            <div class="px-8 sm:px-12 pt-10 pb-8">

                <!-- Logo del sistema -->
                <div class="text-center" style="font-family: 'Montserrat', sans-serif;">
                    <div class="inline-flex items-center gap-3.5">
                        <span class="w-16 h-16 rounded-2xl bg-[#D6092C] text-white flex items-center justify-center flex-shrink-0">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5"/>
                                <path d="M12 12l8 -4.5"/>
                                <path d="M12 12l0 9"/>
                                <path d="M12 12l-8 -4.5"/>
                            </svg>
                        </span>
                        <span class="text-left">
                            <span class="block text-5xl font-extrabold tracking-tight leading-none text-[#D6092C]">PAÑOL</span>
                            <span class="block mt-1.5 text-xs font-semibold uppercase tracking-[0.2em] text-gray-800">Inventario UCSC</span>
                        </span>
                    </div>
                </div>

                <h1 class="mt-8 text-center text-lg font-medium text-gray-800">Iniciar sesión</h1>

                @if ($errors->any())
                    <div class="mt-4 flex items-start gap-2 bg-red-50 border border-red-200 text-red-800 text-sm rounded-lg px-3 py-2.5">
                        <svg class="w-5 h-5 flex-shrink-0 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ url('/login') }}" class="mt-5 space-y-5">
                    @csrf

                    <!-- Usuario -->
                    <div>
                        <label for="usuario" class="block text-sm font-medium text-gray-800 mb-1.5">RUT o correo institucional</label>
                        <div class="relative">
                            <svg class="w-5 h-5 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.1a7.5 7.5 0 0 1 15 0A17.9 17.9 0 0 1 12 21.75c-2.68 0-5.22-.59-7.5-1.65Z"/></svg>
                            <input id="usuario" name="usuario" type="text" value="{{ old('usuario') }}" required autofocus autocomplete="username"
                                   placeholder="Ej: 12.345.678-9"
                                   class="w-full rounded-lg border border-gray-300 pl-11 pr-4 py-3 text-gray-800 placeholder-gray-400 outline-none transition focus:border-[#D6092C] focus:ring-4 focus:ring-red-100">
                        </div>
                    </div>

                    <!-- Contraseña -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-800 mb-1.5">Contraseña</label>
                        <div class="relative">
                            <svg class="w-5 h-5 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                            <input id="password" name="password" type="password" required autocomplete="current-password"
                                   placeholder="Tu contraseña"
                                   class="w-full rounded-lg border border-gray-300 pl-11 pr-20 py-3 text-gray-800 placeholder-gray-400 outline-none transition focus:border-[#D6092C] focus:ring-4 focus:ring-red-100">
                            <button type="button" id="verPassword"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 text-sm text-gray-500 hover:text-[#D6092C] px-2 py-1 rounded">
                                Mostrar
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-end text-sm">
                        <a href="#" class="font-medium text-gray-600 hover:text-[#D6092C]">¿Olvidaste tu contraseña?</a>
                    </div>

                    <button type="submit"
                            class="w-full bg-[#D6092C] hover:bg-[#b5071f] active:scale-[0.99] text-white font-bold py-3.5 rounded-lg shadow-md transition">
                        Ingresar
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                    <img src="{{ asset('Logo-UCSC-Color-Horizontal.png') }}" alt="Universidad Católica de la Santísima Concepción"
                         class="h-16 w-auto mx-auto object-contain">
                </div>
            </div>

            <footer class="bg-gray-50 border-t border-gray-200 px-6 py-4 text-center text-sm text-gray-600">
                Universidad Católica de la Santísima Concepción
            </footer>
        </div>
    </main>

    <script>
        // mostrar u ocultar la contraseña
        document.getElementById('verPassword').addEventListener('click', function () {
            const campo = document.getElementById('password');
            const oculto = campo.type === 'password';
            campo.type = oculto ? 'text' : 'password';
            this.textContent = oculto ? 'Ocultar' : 'Mostrar';
        });
    </script>
</body>
</html>
