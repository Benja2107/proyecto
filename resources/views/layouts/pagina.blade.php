@php($unidadesCarro = array_sum(session('carro', [])))
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo') · Inventario del Pañol</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">

    <!-- Encabezado -->
    <header class="bg-[#D6092C] border-b border-[#b5071f] shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-3.5 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center space-x-3">
                <img src="{{ asset('Logo-UCSC-Color-Horizontal.png') }}" alt="Logo UCSC" class="h-10 w-auto object-contain" style="filter: brightness(0) invert(1);">
                <span class="h-6 w-px bg-white/40 hidden sm:block"></span>
                <span class="text-xs font-bold uppercase tracking-wider text-white hidden sm:block">Inventario del Pañol</span>
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-white border border-white/70 hover:bg-white/10 px-3.5 py-2 rounded-full">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Catálogo
                </a>
                <a href="{{ url('/carrito') }}" class="relative inline-flex items-center gap-2 text-xs font-semibold text-[#D6092C] bg-white hover:bg-red-50 px-4 py-2 rounded-full shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                    Carro
                    @if($unidadesCarro)
                        <span class="absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 rounded-full bg-gray-900 text-white text-[11px] font-bold flex items-center justify-center">{{ $unidadesCarro }}</span>
                    @endif
                </a>
            </div>
        </div>
    </header>

    <!-- Mensaje de exito -->
    @if(session('exito'))
        <div id="aviso" class="fixed top-4 left-1/2 -translate-x-1/2 z-50 bg-green-50 border border-green-200 text-green-800 text-sm font-semibold px-4 py-3 rounded-lg shadow-lg">
            {{ session('exito') }}
        </div>
        <script>setTimeout(() => document.getElementById('aviso')?.remove(), 5000);</script>
    @endif

    <main class="max-w-6xl mx-auto px-4 py-8">
        @yield('contenido')
    </main>
</body>
</html>
