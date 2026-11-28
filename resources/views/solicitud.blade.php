<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $item['nombre'] }} - Pañol UCSC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#fafafa] text-[#333333] font-sans antialiased min-h-screen">

    <!-- Franja institucional superior -->
    <div class="h-2 w-full bg-red-700"></div>

    <!-- Barra de navegación con botón de volver atrás -->
    <header class="bg-white border-b border-gray-200 py-3 shadow-sm">
        <div class="container mx-auto px-4 lg:px-8 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('Logo-UCSC-Color-Horizontal.png') }}" alt="Logo UCSC" class="h-10 w-auto object-contain">
                <span class="text-xs font-bold uppercase tracking-wider border-l border-gray-300 pl-3 text-gray-800">
                    Inventario del Pañol
                </span>
            </div>
            
            <!-- Botón volver atrás -->
            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-sm font-medium text-gray-600 hover:text-red-700 hover:bg-gray-100 border border-gray-200 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Volver al catálogo</span>
            </a>
        </div>
    </header>

    <div class="container mx-auto px-4 lg:px-8 py-6 max-w-7xl">

        <!-- Migas de pan -->
        <nav class="flex items-center space-x-2 text-xs text-gray-500 mb-6">
            <a href="/" class="hover:text-red-700 hover:underline">Inicio</a>
            <span>›</span>
            <a href="/" class="hover:text-red-700 hover:underline">Catálogo</a>
            <span>›</span>
            <span>{{ $item['area_nombre'] }}</span>
            <span>›</span>
            <span class="font-semibold text-gray-800">{{ $item['nombre'] }}</span>
        </nav>

        <!-- Contenedor principal (2 columnas) -->
        @php($maximo = min($item['stock'] - $enCarro, \App\Models\Reserva::LIMITE - $totalCarro))
        <div class="bg-white border border-gray-200 rounded-lg p-6 lg:p-10 shadow-sm"
             x-data="{
                 cantidad: 1,
                 stockMaximo: {{ max(0, $maximo) }},
                 incrementar() { if (this.cantidad < this.stockMaximo) this.cantidad++; },
                 decrementar() { if (this.cantidad > 1) this.cantidad--; }
             }">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

                <!-- Columna izquierda: imagen del producto -->
                <div class="lg:col-span-7">
                    <div class="w-full bg-gray-50 border-transparent rounded-2xl h-96 sm:h-[430px] flex flex-col items-center justify-center p-6">
                        <svg class="w-28 h-28 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span class="text-xs uppercase tracking-wider text-gray-400 font-medium">Imagen del producto</span>
                    </div>
                </div>

                <!-- Columna derecha: datos y selector de cantidad -->
                <div class="lg:col-span-5 flex flex-col">
                    
                    <!-- Nombre del insumo -->
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 leading-tight mb-5 pb-5 border-b border-gray-200">
                        {{ $item['nombre'] }}
                    </h1>

                    <!-- Estado del stock -->
                    <div class="mb-6">
                        <span class="inline-block mb-3 text-xs font-bold uppercase tracking-wider text-[#D6092C]">
                            {{ $item['fungible'] ? 'Fungible' : 'No fungible' }}
                        </span>

                        <div class="flex items-baseline space-x-2">
                            <span class="text-3xl font-extrabold {{ $item['stock'] > 0 ? 'text-gray-900' : 'text-gray-400' }}">
                                {{ $item['stock'] }}
                            </span>
                            <span class="text-sm text-gray-700 font-bold">unidades disponibles</span>
                        </div>

                        @if($item['stock'] > 0)
                            <p class="text-xs font-semibold text-green-700 mt-2">Disponible para préstamo</p>
                        @else
                            <p class="text-xs font-semibold text-red-700 mt-2">No disponible por ahora</p>
                        @endif
                    </div>

                    <!-- Formulario con selector de cantidad -->
                    @error('cantidad')
                        <div class="mb-4 text-xs font-semibold text-red-700 bg-red-50 border border-red-200 rounded-lg px-3 py-2">{{ $message }}</div>
                    @enderror

                    @if($enCarro)
                        <div class="mb-4 text-xs text-gray-700 bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 flex items-center justify-between gap-2">
                            <span>Ya tienes <strong>{{ $enCarro }}</strong> en tu carro.</span>
                            <a href="{{ url('/carrito') }}" class="font-semibold text-[#D6092C] hover:underline">Ver carro</a>
                        </div>
                    @endif

                    <form method="POST" action="{{ url('/carrito/' . $item['id']) }}" class="space-y-4 mb-6">
                        @csrf

                        @if($item['stock'] > 0 && $maximo <= 0)
                            <button type="button" disabled
                                    class="w-full h-11 bg-gray-200 text-gray-500 text-sm font-semibold rounded cursor-not-allowed">
                                {{ $enCarro >= $item['stock'] ? 'Ya tienes todo el stock en tu carro' : 'Llegaste al máximo de ' . \App\Models\Reserva::LIMITE . ' unidades por reserva' }}
                            </button>
                        @elseif($item['stock'] > 0)
                            <div class="flex items-center gap-3">
                                
                                <!-- Contador de cantidad: [-] 1 [+] -->
                                <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden bg-white shadow-sm h-11">
                                    <button type="button" @click="decrementar()" 
                                            class="px-3.5 h-full text-gray-600 hover:bg-gray-100 transition font-bold select-none text-base">
                                        −
                                    </button>
                                    <input type="text" id="cant_input" name="cantidad" x-model="cantidad" readonly
                                           class="w-12 text-center text-sm font-bold text-gray-800 focus:outline-none border-x border-gray-200 bg-transparent">
                                    <button type="button" @click="incrementar()" 
                                            class="px-3.5 h-full text-gray-600 hover:bg-gray-100 transition font-bold select-none text-base">
                                        +
                                    </button>
                                </div>

                                <!-- Botón agregar al carro -->
<button type="submit" class="flex-1 h-11 bg-red-700 hover:bg-red-800 text-white text-sm font-semibold rounded-lg transition-colors flex items-center justify-center gap-2 shadow-md">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    <span>Agregar al carro</span>
                                </button>
                            </div>
                        @else
                            <button type="button" disabled
                                    class="w-full h-11 bg-gray-200 text-gray-500 text-sm font-semibold rounded cursor-not-allowed">
                                Insumo no disponible
                            </button>
                        @endif

                    </form>

                    <!-- Código al pie -->
                    <div class="mt-auto pt-3 border-t border-gray-100 flex items-center justify-between text-[11px] text-gray-400">
                        <span>Pañol UCSC</span>
                    </div>

                </div>

            </div>

        </div>

    </div>

</body>
</html>