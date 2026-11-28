<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Inventario Docente</title>
    <!-- Estilos de Tailwind y Livewire -->
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-50">

    @if(session('exito'))
        <div x-data="{ ver: true }" x-init="setTimeout(() => ver = false, 5000)" x-show="ver" x-transition
             class="fixed top-4 left-1/2 -translate-x-1/2 z-50 bg-green-50 border border-green-200 text-green-800 text-sm font-semibold px-4 py-3 rounded-lg shadow-lg">
            {{ session('exito') }}
        </div>
    @endif
    
    <!-- Catálogo -->
    <div class="px-4 sm:px-6 lg:px-8 pb-10">
        <livewire:catalogo />
    </div>

    @livewireScripts
</body>
</html>