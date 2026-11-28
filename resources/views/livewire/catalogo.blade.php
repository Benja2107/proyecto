<div x-data="{ modalImagenAbierto: false, tituloImagen: '' }" wire:poll.10m.keep-alive>

    <!-- Encabezado superior: logo a la izquierda y buscador al centro -->
    <header class="sticky top-0 z-40 bg-[#D6092C] border-b border-[#b5071f] shadow-md mb-6 -mx-4 sm:-mx-6 lg:-mx-8 px-4 sm:px-6 lg:px-8 py-3.5">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
            
            <!-- 1. Logo UCSC arriba a la izquierda -->
            <div class="flex items-center space-x-3 flex-shrink-0">
                <img src="{{ asset('Logo-UCSC-Color-Horizontal.png') }}" 
                     alt="Logo UCSC" 
                     class="h-10 w-auto object-contain"
                     style="filter: brightness(0) invert(1);"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                
                <!-- Respaldo visual automático por si la imagen tiene otra extensión -->
                <div style="display: none;" class="items-center space-x-2">
                    <span class="text-2xl font-black tracking-tight text-white">UCSC</span>
                </div>

                <span class="h-6 w-px bg-white/40 hidden sm:block"></span>
                <span class="text-xs font-bold uppercase tracking-wider text-white hidden sm:block">Inventario del Pañol</span>
            </div>

            <!-- 2. Buscador arriba al centro -->
            <div class="w-full max-w-xl flex-1">
                <div class="relative">
                    <input type="text" 
                           wire:model.live.debounce.300ms="buscar" 
                           placeholder="Buscar entre los {{ $totalInsumos }} insumos por nombre, SKU (ej. Pañol-0012) o estante (ej. Estante A1)..." 
                           class="w-full border border-transparent rounded-full pl-10 pr-9 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-white/60 focus:border-white bg-white transition-all shadow-inner">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    
                    @if($buscar !== '')
                        <button type="button" wire:click="$set('buscar', '')" class="absolute right-3 top-2.5 text-gray-400 hover:text-red-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    @endif
                </div>
            </div>

            <!-- 3. Botones de la derecha -->
            <div class="flex items-center justify-end gap-2 flex-shrink-0">
                @can('encargado')
                    <a href="{{ url('/insumos/nuevo') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-white border border-white/70 hover:bg-white/10 px-3.5 py-2 rounded-full transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        Nuevo insumo
                    </a>
                    <a href="{{ url('/reservas') }}" class="relative inline-flex items-center gap-1.5 text-xs font-semibold text-white border border-white/70 hover:bg-white/10 px-3.5 py-2 rounded-full transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/></svg>
                        Reservas
                        @if($reservasPendientes)
                            <span class="absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 rounded-full bg-white text-[#D6092C] text-[11px] font-bold flex items-center justify-center shadow">{{ $reservasPendientes }}</span>
                        @endif
                    </a>
                @endcan
                <a href="{{ url('/carrito') }}" class="relative inline-flex items-center gap-2 text-xs font-semibold text-[#c8102e] bg-white hover:bg-red-50 px-4 py-2 rounded-full shadow-sm transition-colors">@if($unidadesCarro)<span class="absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 rounded-full bg-gray-900 text-white text-[11px] font-bold flex items-center justify-center">{{ $unidadesCarro }}</span>@endif<svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>Carro</a>

                <!-- Menú del usuario -->
                <div class="relative" x-data="{ menu: false }" @click.away="menu = false">
                    <button type="button" @click="menu = !menu" title="{{ auth()->user()->name }}"
                            class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 border border-white/60 text-white text-sm font-bold flex items-center justify-center transition-colors">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </button>
                    <div x-show="menu" x-transition style="display: none;"
                         class="absolute right-0 mt-2 w-60 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50">
                        <div class="px-4 pb-2 border-b border-gray-100">
                            <p class="text-sm font-semibold text-gray-800 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                            <span class="inline-block mt-1.5 text-[10px] font-bold uppercase tracking-wider {{ auth()->user()->esEncargado() ? 'text-[#c8102e]' : 'text-gray-600' }}">
                                {{ auth()->user()->esEncargado() ? 'Encargado del pañol' : 'Docente' }}
                            </span>
                        </div>
                        <a href="{{ url('/reservas') }}" class="w-full px-4 py-2 mt-1 text-sm text-gray-700 hover:bg-red-50 hover:text-[#c8102e] flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                            {{ auth()->user()->esEncargado() ? 'Reservas' : 'Mis reservas' }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 mt-1 text-sm text-gray-700 hover:bg-red-50 hover:text-[#c8102e] flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </header>

    <!-- Contenido principal (barra lateral + catálogo) -->
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row gap-6">
        
        <!-- Barra lateral (filtros) -->
        <aside class="w-full md:w-72 flex-shrink-0 pb-2" x-data="{ filtrosAbiertos: false }">

            <!-- Filtros (en celular se pliegan) -->
            <div class="flex items-center justify-between px-1 mb-4 md:mb-4">
                <button type="button" @click="filtrosAbiertos = !filtrosAbiertos"
                        class="flex items-center gap-2 text-sm font-bold text-gray-800 md:cursor-default">
                    <svg class="w-4 h-4 text-[#D6092C]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75"/></svg>
                    Filtros
                    <svg class="w-4 h-4 text-gray-400 transition-transform md:hidden" :class="{ 'rotate-180': filtrosAbiertos }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                @if($hayFiltros)
                    <button type="button" wire:click="limpiarFiltros" class="text-xs font-semibold text-[#D6092C] hover:underline">Limpiar filtros</button>
                @endif
            </div>

            <div class="space-y-4" :class="filtrosAbiertos ? 'block' : 'hidden md:block'">

            <!-- Tipo de insumo -->
            <section class="bg-white border border-gray-200 rounded-xl p-4" x-data="{ abiertoTipo: true }">
                <div class="w-full flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <button type="button" @click="abiertoTipo = !abiertoTipo" class="font-bold text-[11px] uppercase tracking-wider text-[#D6092C]">Tipo de insumo</button>
                        <div class="relative" x-data="{ abierto: false }">
                            <button type="button" @click="abierto = !abierto" class="w-4 h-4 rounded-full bg-red-50 border border-red-300 hover:bg-red-100 text-red-700 flex items-center justify-center text-[10px] font-bold focus:outline-none">?</button>
                            <div x-show="abierto" @click.away="abierto = false" style="display: none;" class="absolute left-6 top-0 w-56 bg-white border border-gray-200 p-3 text-xs text-gray-600 rounded-lg shadow-lg z-20 leading-relaxed">
                                <strong>Fungible:</strong> se consume con el uso (ej. cinta, soldadura).<br>
                                <strong>No fungible:</strong> se devuelve tras su uso (ej. herramientas).
                            </div>
                        </div>
                    </div>
                    <button type="button" @click="abiertoTipo = !abiertoTipo" class="text-gray-400" title="Mostrar u ocultar">
                        <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': abiertoTipo }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                </div>
                <div x-show="abiertoTipo" x-transition class="space-y-1 mt-3">
                    @foreach(['todos' => ['Todos', $totalInsumos], 'fungibles' => ['Fungibles', $cantidadFungibles], 'no_fungibles' => ['No fungibles', $totalInsumos - $cantidadFungibles]] as $valor => [$texto, $n])
                        <label class="flex items-center gap-3 px-2 py-1.5 rounded-lg cursor-pointer hover:bg-gray-50 {{ $filtroFungible === $valor ? 'bg-red-50/60' : '' }}">
                            <input type="radio" value="{{ $valor }}" wire:model.live="filtroFungible" class="text-[#D6092C] focus:ring-[#D6092C]">
                            <span class="flex-1 text-sm {{ $filtroFungible === $valor ? 'font-bold text-gray-900' : 'font-semibold text-gray-700' }}">{{ $texto }}</span>
                            <span class="text-xs text-gray-400 tabular-nums">{{ $n }}</span>
                        </label>
                    @endforeach
                </div>
            </section>

            <!-- Estado del stock -->
            <section class="bg-white border border-gray-200 rounded-xl p-4" x-data="{ abiertoStock: true }">
                <button type="button" @click="abiertoStock = !abiertoStock" class="w-full flex items-center justify-between">
                    <h3 class="font-bold text-[11px] uppercase tracking-wider text-[#D6092C]">Estado del stock</h3>
                    <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': abiertoStock }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                @php
                    $estados = [
                        'todos' => ['Todos', $totalInsumos],
                        'disponible' => ['Disponibles', $totalInsumos - $cantidadPoco - $cantidadAgotados],
                        'poco' => ['Poco stock', $cantidadPoco],
                        'agotado' => ['Agotados', $cantidadAgotados],
                    ];
                    if (auth()->user()->can('encargado')) {
                        $estados['reponer'] = ['Por reponer', $cantidadPoco + $cantidadAgotados];
                    }
                @endphp
                <div x-show="abiertoStock" x-transition class="space-y-1 mt-3">
                    @foreach($estados as $valor => [$texto, $n])
                        <label class="flex items-center gap-3 px-2 py-1.5 rounded-lg cursor-pointer hover:bg-gray-50 {{ $filtroStock === $valor ? 'bg-red-50/60' : '' }}">
                            <input type="radio" value="{{ $valor }}" wire:model.live="filtroStock" class="text-[#D6092C] focus:ring-[#D6092C]">
                            <span class="flex-1 text-sm {{ $filtroStock === $valor ? 'font-bold text-gray-900' : 'font-semibold text-gray-700' }}">{{ $texto }}</span>
                            <span class="text-xs text-gray-400 tabular-nums">{{ $n }}</span>
                        </label>
                    @endforeach
                </div>
            </section>

            <!-- Áreas del inventario -->
            <section class="bg-white border border-gray-200 rounded-xl p-4" x-data="{ abiertoAreas: true }">
                <button type="button" @click="abiertoAreas = !abiertoAreas" class="w-full flex items-center justify-between">
                    <h3 class="font-bold text-[11px] uppercase tracking-wider text-[#D6092C]">
                        Áreas del inventario
                        @if(count($areasSeleccionadas))
                            <span class="ml-1 normal-case tracking-normal font-semibold text-[#D6092C]">({{ count($areasSeleccionadas) }})</span>
                        @endif
                    </h3>
                    <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': abiertoAreas }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <div x-show="abiertoAreas" x-transition class="space-y-1 mt-3">
                    @foreach(\App\Models\Insumo::AREAS as $letra => $nombreArea)
                        @php($marcada = in_array($letra, $areasSeleccionadas))
                        <label class="relative flex items-center gap-3 px-2 py-1.5 rounded-lg cursor-pointer hover:bg-gray-50 group {{ $marcada ? 'bg-red-50/60' : '' }}">
                            <input type="checkbox" value="{{ $letra }}" wire:model.live="areasSeleccionadas" class="sr-only">
                            <span class="w-7 h-7 flex-shrink-0 rounded-lg flex items-center justify-center text-xs font-bold transition-colors {{ $marcada ? 'bg-[#D6092C] text-white' : 'bg-gray-100 text-[#D6092C] group-hover:bg-red-100' }}">
                                {{ $letra }}
                            </span>
                            <span class="flex-1 text-sm leading-snug {{ $marcada ? 'font-bold text-gray-900' : 'font-semibold text-gray-700' }}">{{ $nombreArea }}</span>
                            <span class="text-xs text-gray-400 tabular-nums">{{ $conteoAreas[$letra] ?? 0 }}</span>
                        </label>
                    @endforeach
                </div>
            </section>
            </div>
        </aside>

        <!-- Sección principal: barra superior y grilla -->
        <section class="flex-1 min-w-0">

            <!-- Aviso de stock (solo encargado) -->
            @if(auth()->user()->can('encargado') && $cantidadPoco + $cantidadAgotados > 0 && $filtroStock === 'todos')
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-amber-50 border border-amber-200 text-amber-900 rounded-lg px-4 py-3 mb-4 text-sm">
                    <div class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                        <span>
                            Hay
                            @if($cantidadAgotados > 0)
                                <button type="button" wire:click="verPorReponer('agotado')" class="font-bold underline hover:text-red-700">{{ $cantidadAgotados }} {{ $cantidadAgotados === 1 ? 'insumo agotado' : 'insumos agotados' }}</button>
                            @endif
                            @if($cantidadAgotados > 0 && $cantidadPoco > 0) y @endif
                            @if($cantidadPoco > 0)
                                <button type="button" wire:click="verPorReponer('poco')" class="font-bold underline hover:text-red-700">{{ $cantidadPoco }} con poco stock</button>
                                <span class="text-amber-700">({{ \App\Models\Insumo::POCO_STOCK }} o menos)</span>
                            @endif
                        </span>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <button type="button" wire:click="verPorReponer" class="text-xs font-semibold bg-white border border-amber-300 hover:border-amber-500 px-3 py-1.5 rounded-md">Ver por reponer</button>
                        <a href="{{ url('/exportar-stock?solo=reponer') }}" class="text-xs font-semibold bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded-md">Descargar lista</a>
                    </div>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-transparent py-2 mb-6 text-sm gap-3">
                <div class="flex items-center space-x-3">
                    <div>
                        Mostrando <strong>{{ count($insumos) }}</strong> de <strong>{{ $totalResultados }}</strong> artículos encontrados
                    </div>
                    
                    <div wire:loading class="inline-flex items-center text-xs font-semibold text-red-700 bg-red-50 border border-red-200 px-2 py-0.5 rounded gap-1.5 transition">
                        <svg class="animate-spin h-3.5 w-3.5 text-red-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span>Filtrando...</span>
                    </div>
                </div>

                <div class="flex items-center space-x-2">
                    <span class="text-gray-500 text-xs sm:text-sm">Ordenar por:</span>
                    <select wire:model.live="ordenarPor" class="border border-gray-400 px-2 py-1 outline-none text-gray-700 rounded bg-white text-xs sm:text-sm cursor-pointer focus:ring-1 focus:ring-red-700">
                        <option value="nombre_asc">Nombre (A - Z)</option>
                        <option value="mayor_stock">Mayor Stock</option>
                        <option value="menor_stock">Menor Stock</option>
                    </select>
                    @can('encargado')
                        <a href="{{ url('/exportar-stock') }}" title="Descarga un Excel con el stock actual de todos los insumos"
                           class="inline-flex items-center gap-1.5 border border-gray-400 hover:border-red-700 hover:text-red-700 bg-white text-gray-700 px-2.5 py-1 rounded text-xs sm:text-sm font-semibold transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            Exportar stock
                        </a>
                    @endcan
                </div>
            </div>

            <!-- Grilla de productos -->
            <div class="transition-opacity duration-200" wire:loading.class="opacity-40 pointer-events-none">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @forelse($insumos as $item)
                        <div wire:key="insumo-{{ $item['id'] }}" class="relative bg-white rounded-xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col group p-3 border border-transparent">

                            @can('encargado')
                                <!-- Editar y eliminar -->
                                <div class="absolute top-4 right-4 z-10 flex gap-1.5">
                                    <a href="{{ url('/insumos/' . $item['id'] . '/editar') }}" title="Editar insumo"
                                       class="w-8 h-8 rounded-full bg-white/90 border border-gray-200 text-gray-600 hover:text-[#c8102e] hover:border-red-300 shadow-sm flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ url('/insumos/' . $item['id']) }}"
                                          onsubmit="return confirm('¿Eliminar «{{ addslashes($item['nombre']) }}» del catálogo?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Eliminar insumo"
                                                class="w-8 h-8 rounded-full bg-white/90 border border-gray-200 text-gray-600 hover:text-white hover:bg-red-700 hover:border-red-700 shadow-sm flex items-center justify-center">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.76-2.164-1.884-2.201a51.964 51.964 0 0 0-3.32 0c-1.123.037-1.884 1.022-1.884 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                        </button>
                                    </form>
                                </div>
                            @endcan

                            <div @click="modalImagenAbierto = true; tituloImagen = '{{ addslashes($item['nombre']) }}'" 
                                 class="h-32 bg-gray-50/80 rounded-lg flex items-center justify-center mb-3 cursor-pointer relative overflow-hidden group/img">
                                <!-- Fungible / no fungible -->
                                @if($item['fungible'])
                                    <span class="absolute top-2 left-2 z-[1] text-[10px] font-semibold text-amber-700 bg-amber-50 border border-amber-200 px-2.5 py-0.5 rounded-full">Fungible</span>
                                @else
                                    <span class="absolute top-2 left-2 z-[1] text-[10px] font-medium text-gray-600 bg-white border border-gray-200 px-2.5 py-0.5 rounded-full">No fungible</span>
                                @endif
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover/img:bg-opacity-5 transition-all flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-400 opacity-50 group-hover/img:opacity-100 transition transform scale-75 group-hover/img:scale-100 drop-shadow-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                </div>
                            </div>

                            <div class="flex-1 flex flex-col px-1">
                                
                                <!-- Área -->
                                <div class="flex items-start gap-1.5 mb-1.5 text-[11px] font-medium uppercase tracking-wide text-gray-500 leading-snug">
                                    <span class="flex-shrink-0 font-bold text-[#D6092C]">{{ $item['area_codigo'] }}</span>
                                    <span>{{ $item['area_nombre'] }}</span>
                                </div>

                                <h3 class="text-sm font-bold text-gray-800 leading-snug group-hover:text-red-700 transition-colors cursor-pointer mb-1">
                                    {{ $item['nombre'] }}
                                </h3>
                                
                                
                                <div class="mt-auto flex items-end justify-between pt-3 border-t border-gray-50">
                                    <div>
                                        @if($item['estado'] === 'Disponible')
                                            <p class="text-xs font-bold text-green-700">Disponible</p>
                                        @elseif($item['estado'] === 'Poco Stock')
                                            <p class="text-xs font-bold text-amber-600">Poco stock</p>
                                        @else
                                            <p class="text-xs font-bold text-red-700">Agotado</p>
                                        @endif
                                        <span class="text-[11px] text-gray-500">{{ $item['stock'] }} {{ $item['stock'] === 1 ? 'unidad' : 'unidades' }}</span>
                                    </div>
                                    
                                    @if($item['stock'] > 0)
                                        <a href="{{ url('/solicitar/' . $item['id']) }}" 
                                           class="bg-red-50 text-red-700 border border-red-100 hover:bg-red-700 hover:text-white px-3.5 py-1.5 rounded-md text-xs font-bold transition-colors text-center inline-block shadow-sm">
                                            Solicitar
                                        </a>
                                    @else
                                        <button class="text-gray-400 bg-gray-50 px-3.5 py-1.5 rounded-md text-xs font-bold cursor-not-allowed border border-transparent" disabled>
                                            Solicitar
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center">
                            <p class="text-gray-500 font-semibold">No se encontraron insumos con estos filtros.</p>
                        </div>
                    @endforelse
                </div>
            </div> 

            <!-- Botón cargar más (solo aparece si quedan artículos por mostrar) -->
            @if(count($insumos) < $totalResultados)
                <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                    <button type="button" 
                            wire:click="cargarMas" 
                            class="w-full sm:w-auto px-10 py-2.5 border-2 border-solid border-gray-400 bg-white rounded-lg text-gray-700 font-bold hover:border-red-700 hover:text-red-700 hover:bg-red-50 transition-colors text-sm shadow-sm">
                        Cargar más artículos ({{ $totalResultados - count($insumos) }} restantes)
                    </button>
                </div>
            @endif

        </section>
    </div>

    <!-- Modal de imagen -->
    <div x-show="modalImagenAbierto" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75" x-transition.opacity>
        <div @click.away="modalImagenAbierto = false" class="bg-white rounded-lg p-1 max-w-2xl w-full mx-4 relative flex flex-col shadow-2xl">
            <div class="flex justify-between items-center px-4 py-2 border-b border-gray-100">
                <h3 class="text-sm font-bold text-gray-800" x-text="tituloImagen"></h3>
                <button @click="modalImagenAbierto = false" class="text-gray-500 hover:text-red-700 rounded-full p-1 transition focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="h-80 sm:h-96 bg-gray-50 flex items-center justify-center">
                <svg class="w-24 h-24 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
        </div>
    </div>

</div>
