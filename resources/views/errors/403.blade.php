<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sin permiso · Inventario del Pañol</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border-t-[6px] border-[#D6092C] px-8 py-10 text-center">
        <div class="w-14 h-14 mx-auto rounded-full bg-red-50 text-[#D6092C] flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
        </div>
        <h1 class="mt-5 text-xl font-bold text-gray-900">No tienes permiso para esta sección</h1>
        <p class="mt-2 text-sm text-gray-600">Esta parte del sistema es solo para el encargado del pañol.</p>
        <a href="{{ url('/') }}" class="mt-6 inline-block bg-[#D6092C] hover:bg-[#b5071f] text-white text-sm font-bold px-6 py-2.5 rounded-lg shadow-sm">
            Volver al catálogo
        </a>
    </div>
</body>
</html>
