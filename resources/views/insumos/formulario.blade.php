@php($editando = $insumo->exists)
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $editando ? 'Editar insumo' : 'Nuevo insumo' }} · Inventario del Pañol</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">

    <header class="bg-[#D6092C] border-b border-[#b5071f] shadow-md">
        <div class="max-w-3xl mx-auto px-4 py-3.5 flex items-center justify-between gap-4">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('Logo-UCSC-Color-Horizontal.png') }}" alt="Logo UCSC" class="h-10 w-auto object-contain" style="filter: brightness(0) invert(1);">
                <span class="h-6 w-px bg-white/40 hidden sm:block"></span>
                <span class="text-xs font-bold uppercase tracking-wider text-white hidden sm:block">Inventario del Pañol</span>
            </div>
            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#c8102e] bg-white hover:bg-red-50 px-4 py-2 rounded-full shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Volver al catálogo
            </a>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 py-8">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
            <div class="px-6 sm:px-8 py-5 border-b border-gray-100">
                <h1 class="text-xl font-bold text-gray-900">{{ $editando ? 'Editar insumo' : 'Nuevo insumo' }}</h1>
                <p class="text-sm text-gray-500 mt-1">
                    @if($editando)
                        Los cambios se ven de inmediato en el catálogo.
                    @else
                        Completa los datos y el insumo aparecerá en el catálogo.
                    @endif
                </p>
            </div>

            @if ($errors->any())
                <div class="mx-6 sm:mx-8 mt-5 bg-red-50 border border-red-200 text-red-800 text-sm rounded-lg px-4 py-3">
                    <p class="font-semibold mb-1">Revisa estos datos:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $editando ? url('/insumos/' . $insumo->id) : url('/insumos') }}" class="px-6 sm:px-8 py-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                @csrf
                @if($editando) @method('PUT') @endif

                <div class="sm:col-span-2">
                    <label for="nombre" class="block text-sm font-medium mb-1.5">Nombre del insumo</label>
                    <input id="nombre" name="nombre" type="text" required maxlength="255" value="{{ old('nombre', $insumo->nombre) }}"
                           placeholder="Ej: Multímetro digital UT89X"
                           class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 outline-none focus:border-[#c8102e] focus:ring-4 focus:ring-red-100 @error('nombre') border-red-400 @enderror">
                </div>

                <div>
                    <label for="sku" class="block text-sm font-medium mb-1.5">SKU</label>
                    <input id="sku" name="sku" type="text" required maxlength="50" value="{{ old('sku', $insumo->sku) }}"
                           placeholder="Ej: Pañol-0700"
                           class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 outline-none focus:border-[#c8102e] focus:ring-4 focus:ring-red-100 @error('sku') border-red-400 @enderror">
                    <p class="text-xs text-gray-500 mt-1">Código único, el mismo que en el Excel.</p>
                </div>

                <div>
                    <label for="estante" class="block text-sm font-medium mb-1.5">Estante</label>
                    <input id="estante" name="estante" type="text" maxlength="10" value="{{ old('estante', $insumo->codigo_estante) }}"
                           placeholder="Ej: A1 (vacío = General)"
                           class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 uppercase outline-none focus:border-[#c8102e] focus:ring-4 focus:ring-red-100 @error('estante') border-red-400 @enderror">
                    <p class="text-xs text-gray-500 mt-1">La letra define el área: A Electrónica, B Electricidad, C Refrigeración, D Misceláneos, E Maletas, F Htas. eléctricas, G Construcción, H Topografía y EPP.</p>
                </div>

                <div>
                    <label for="stock" class="block text-sm font-medium mb-1.5">Stock (unidades)</label>
                    <input id="stock" name="stock" type="number" required min="0" step="1" value="{{ old('stock', $insumo->stock) }}"
                           class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 outline-none focus:border-[#c8102e] focus:ring-4 focus:ring-red-100 @error('stock') border-red-400 @enderror">
                </div>

                <div class="sm:col-span-2">
                    <input type="hidden" name="fungible" value="0">
                    <label class="inline-flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="fungible" value="1" @checked(old('fungible', $insumo->fungible))
                               class="mt-0.5 w-4 h-4 rounded border-gray-300 text-[#c8102e] focus:ring-[#c8102e]">
                        <span>
                            <span class="text-sm font-medium">Es fungible</span>
                            <span class="block text-xs text-gray-500">Se consume con el uso (ej. cinta, soldadura). Si se devuelve tras usarlo, déjalo sin marcar.</span>
                        </span>
                    </label>
                </div>

                <div class="sm:col-span-2 flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2 border-t border-gray-100">
                    <a href="{{ url('/') }}" class="text-center px-5 py-2.5 rounded-lg border border-gray-300 text-sm font-semibold text-gray-700 hover:bg-gray-50 mt-3 sm:mt-4">Cancelar</a>
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#c8102e] hover:bg-[#a30d25] text-white text-sm font-bold shadow-sm sm:mt-4 mt-3">
                        {{ $editando ? 'Guardar cambios' : 'Agregar insumo' }}
                    </button>
                </div>
            </form>
        </div>

        @if($editando)
            <!-- Eliminar -->
            <div class="mt-6 bg-white border border-red-200 rounded-xl px-6 sm:px-8 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-sm font-bold text-red-800">Eliminar insumo</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Deja de aparecer en el catálogo. Aunque siga en el Excel, no se vuelve a cargar.</p>
                </div>
                <form method="POST" action="{{ url('/insumos/' . $insumo->id) }}"
                      onsubmit="return confirm('¿Eliminar «{{ addslashes($insumo->nombre) }}» del catálogo?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full sm:w-auto px-5 py-2 rounded-lg border border-red-300 text-red-700 hover:bg-red-700 hover:text-white text-sm font-semibold transition-colors">
                        Eliminar
                    </button>
                </form>
            </div>
        @endif
    </main>
</body>
</html>
