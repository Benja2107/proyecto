@extends('layouts.pagina')

@section('titulo', 'Mi carro')

@section('contenido')
    <div class="flex items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Mi carro</h1>
            <p class="text-sm text-gray-500 mt-1">Revisa los insumos y completa los datos para reservarlos.</p>
        </div>
        <a href="{{ url('/reservas') }}" class="text-sm font-semibold text-[#D6092C] hover:underline whitespace-nowrap">Ver mis reservas</a>
    </div>

    @if($errors->has('carro'))
        <div class="mb-5 bg-red-50 border border-red-200 text-red-800 text-sm rounded-lg px-4 py-3">{{ $errors->first('carro') }}</div>
    @endif

    @if($lineas->isEmpty())
        <!-- Carro vacio -->
        <div class="bg-white border border-gray-200 rounded-xl py-16 px-6 text-center">
            <svg class="w-14 h-14 mx-auto text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
            <p class="mt-4 font-semibold text-gray-700">Tu carro está vacío</p>
            <p class="text-sm text-gray-500 mt-1">Busca los insumos en el catálogo y agrégalos con el botón "Solicitar".</p>
            <a href="{{ url('/') }}" class="mt-6 inline-block bg-[#D6092C] hover:bg-[#b5071f] text-white text-sm font-bold px-6 py-2.5 rounded-lg">Ir al catálogo</a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            <!-- Insumos del carro -->
            <section class="lg:col-span-2 bg-white border border-gray-200 rounded-xl">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="font-bold text-gray-900">Insumos</h2>
                    <span class="text-sm {{ $total > \App\Models\Reserva::LIMITE ? 'text-red-700 font-semibold' : 'text-gray-500' }}">
                        {{ $total }} de {{ \App\Models\Reserva::LIMITE }} unidades
                    </span>
                </div>

                <ul class="divide-y divide-gray-100">
                    @foreach($lineas as $linea)
                        @php($insumo = $linea['insumo'])
                        <li class="px-5 py-4 flex flex-col sm:flex-row sm:items-center gap-4">
                            <div class="w-16 h-16 flex-shrink-0 rounded-lg bg-gray-50 flex items-center justify-center">
                                <svg class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <a href="{{ url('/solicitar/' . $insumo->id) }}" class="font-semibold text-gray-900 hover:text-[#D6092C] leading-snug">{{ $insumo->nombre }}</a>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $insumo->sku }} · {{ $insumo->estante }} ·
                                    <span class="font-semibold text-[#D6092C] uppercase">{{ $insumo->fungible ? 'Fungible' : 'No fungible' }}</span>
                                </p>
                                <p class="text-xs mt-1 {{ $insumo->stock > 0 ? 'text-green-700' : 'text-red-700' }}">{{ $insumo->stock }} disponibles</p>
                            </div>

                            <div class="flex items-center gap-2">
                                <!-- Cambiar cantidad -->
                                <form method="POST" action="{{ url('/carrito/' . $insumo->id) }}" class="flex items-center border border-gray-300 rounded-lg overflow-hidden h-9">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="cantidad" value="{{ $linea['cantidad'] - 1 }}" class="px-3 h-full text-gray-600 hover:bg-gray-100 font-bold" title="Quitar uno">−</button>
                                    <span class="w-10 text-center text-sm font-bold">{{ $linea['cantidad'] }}</span>
                                    <button type="submit" name="cantidad" value="{{ $linea['cantidad'] + 1 }}" class="px-3 h-full text-gray-600 hover:bg-gray-100 font-bold disabled:opacity-30" title="Agregar uno"
                                            @disabled($linea['cantidad'] >= $insumo->stock || $total >= \App\Models\Reserva::LIMITE)>+</button>
                                </form>
                                <!-- Quitar del carro -->
                                <form method="POST" action="{{ url('/carrito/' . $insumo->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-9 h-9 rounded-lg border border-gray-200 text-gray-500 hover:text-white hover:bg-red-700 hover:border-red-700 flex items-center justify-center" title="Quitar del carro">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.76-2.164-1.884-2.201a51.964 51.964 0 0 0-3.32 0c-1.123.037-1.884 1.022-1.884 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>

            <!-- Datos de la reserva -->
            <section class="bg-white border border-gray-200 rounded-xl">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="font-bold text-gray-900">Detalles del ramo</h2>
                </div>

                <form method="POST" action="{{ url('/carrito/confirmar') }}" id="form-reserva" class="px-5 py-5 space-y-4">
                    @csrf

                    <div>
                        <label for="carrera_id" class="block text-sm font-medium mb-1.5">Carrera</label>
                        <select id="carrera_id" name="carrera_id" required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-[#D6092C] focus:ring-4 focus:ring-red-100 @error('carrera_id') border-red-400 @enderror">
                            <option value="">Selecciona la carrera</option>
                            @foreach($carreras as $carrera)
                                <option value="{{ $carrera->id }}" @selected(old('carrera_id') == $carrera->id)>{{ $carrera->nombre }}</option>
                            @endforeach
                        </select>
                        @error('carrera_id') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="ramo" class="block text-sm font-medium mb-1.5">Nombre del ramo</label>
                        <input id="ramo" name="ramo" type="text" required maxlength="120" value="{{ old('ramo') }}" placeholder="Ej: Taller de Hardware"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-[#D6092C] focus:ring-4 focus:ring-red-100 @error('ramo') border-red-400 @enderror">
                        @error('ramo') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Fecha y hora (calendario con el horario del pañol) -->
                    <div class="relative" id="selector-fecha">
                        <label for="fecha_texto" class="block text-sm font-medium mb-1.5">¿Para cuándo lo necesitas?</label>
                        <input type="hidden" name="fecha_necesitada" id="fecha_necesitada" value="{{ old('fecha_necesitada') }}">
                        <button type="button" id="fecha_texto"
                                class="w-full flex items-center justify-between rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-left outline-none focus:border-[#D6092C] focus:ring-4 focus:ring-red-100 @error('fecha_necesitada') border-red-400 @enderror">
                            <span id="fecha_etiqueta" class="text-gray-400">Selecciona fecha y hora</span>
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                        </button>
                        <p class="text-xs text-gray-500 mt-1">Lunes a jueves 10:00–19:00 · viernes 10:00–18:00 · sábado 10:00–14:00</p>
                        @error('fecha_necesitada') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror

                        <div id="panel_fecha" class="hidden absolute z-20 left-0 right-0 mt-2 bg-white border border-gray-200 rounded-xl shadow-xl p-4">
                            <div class="flex items-center justify-between mb-3">
                                <span id="mes_actual" class="font-semibold text-sm"></span>
                                <div class="flex gap-1">
                                    <button type="button" id="mes_anterior" class="w-8 h-8 rounded-md border border-gray-200 hover:bg-gray-50 disabled:opacity-30">‹</button>
                                    <button type="button" id="mes_siguiente" class="w-8 h-8 rounded-md border border-gray-200 hover:bg-gray-50">›</button>
                                </div>
                            </div>
                            <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-semibold text-gray-400 mb-1">
                                <span>lu</span><span>ma</span><span>mi</span><span>ju</span><span>vi</span><span>sá</span><span>do</span>
                            </div>
                            <div id="dias" class="grid grid-cols-7 gap-1"></div>
                            <div class="grid grid-cols-2 gap-2 mt-3">
                                <select id="hora" class="rounded-lg border border-gray-300 px-2 py-2 text-sm" disabled><option value="">Hora</option></select>
                                <select id="minuto" class="rounded-lg border border-gray-300 px-2 py-2 text-sm" disabled><option value="">Minutos</option></select>
                            </div>
                        </div>
                    </div>

                    <p class="text-xs text-[#D6092C]">* Máximo {{ \App\Models\Reserva::LIMITE }} unidades por reserva.</p>

                    <button type="submit" class="w-full bg-[#D6092C] hover:bg-[#b5071f] text-white font-bold py-3 rounded-lg shadow-sm disabled:opacity-50"
                            @disabled($total > \App\Models\Reserva::LIMITE)>
                        Confirmar reserva
                    </button>
                </form>
            </section>
        </div>

        <script>
            (() => {
                // horario del pañol: dia (0 = domingo) => [abre, cierra]
                const HORARIO = { 1: [10, 19], 2: [10, 19], 3: [10, 19], 4: [10, 19], 5: [10, 18], 6: [10, 14] };
                const MINUTOS = ['00', '15', '30', '45'];

                const oculto = document.getElementById('fecha_necesitada');
                const boton = document.getElementById('fecha_texto');
                const etiqueta = document.getElementById('fecha_etiqueta');
                const panel = document.getElementById('panel_fecha');
                const dias = document.getElementById('dias');
                const mesActual = document.getElementById('mes_actual');
                const anterior = document.getElementById('mes_anterior');
                const siguiente = document.getElementById('mes_siguiente');
                const hora = document.getElementById('hora');
                const minuto = document.getElementById('minuto');

                const dos = (n) => String(n).padStart(2, '0');
                const aTexto = (f) => `${f.getFullYear()}-${dos(f.getMonth() + 1)}-${dos(f.getDate())}`;
                const hoy = new Date(); hoy.setHours(0, 0, 0, 0);
                let mes = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
                let diaElegido = '';

                const opcion = (valor, texto) => Object.assign(document.createElement('option'), { value: valor, textContent: texto });

                // horas que quedan disponibles para el dia elegido
                const horasDelDia = (texto) => {
                    const fecha = new Date(texto + 'T12:00');
                    const rango = HORARIO[fecha.getDay()];
                    if (!rango) return [];
                    const ahora = new Date();
                    const lista = [];
                    for (let h = rango[0]; h <= rango[1]; h++) {
                        const mins = (h === rango[1] ? ['00'] : MINUTOS).filter((m) => new Date(`${texto}T${dos(h)}:${m}`) > ahora);
                        if (mins.length) lista.push([h, mins]);
                    }
                    return lista;
                };

                const dibujarCalendario = () => {
                    const nombreMes = mes.toLocaleDateString('es-CL', { month: 'long', year: 'numeric' });
                    mesActual.textContent = nombreMes.charAt(0).toUpperCase() + nombreMes.slice(1);
                    anterior.disabled = mes <= new Date(hoy.getFullYear(), hoy.getMonth(), 1);
                    dias.replaceChildren();
                    const desfase = (mes.getDay() + 6) % 7;
                    for (let i = 0; i < desfase; i++) dias.append(document.createElement('span'));

                    const total = new Date(mes.getFullYear(), mes.getMonth() + 1, 0).getDate();
                    for (let d = 1; d <= total; d++) {
                        const fecha = new Date(mes.getFullYear(), mes.getMonth(), d);
                        const texto = aTexto(fecha);
                        const b = document.createElement('button');
                        b.type = 'button';
                        b.textContent = d;
                        b.dataset.fecha = texto;
                        b.disabled = fecha < hoy || !horasDelDia(texto).length;
                        b.className = 'h-8 rounded-md text-sm ' + (texto === diaElegido
                            ? 'bg-[#D6092C] text-white font-bold'
                            : 'hover:bg-red-50 disabled:text-gray-300 disabled:hover:bg-transparent disabled:cursor-not-allowed');
                        if (fecha.getDay() === 0) b.title = 'Cerrado los domingos';
                        dias.append(b);
                    }
                };

                const llenarHoras = () => {
                    hora.replaceChildren(opcion('', 'Hora'));
                    minuto.replaceChildren(opcion('', 'Minutos'));
                    minuto.disabled = true;
                    horasDelDia(diaElegido).forEach(([h]) => hora.append(opcion(dos(h), `${dos(h)}:00`)));
                    hora.disabled = hora.options.length <= 1;
                };

                const llenarMinutos = () => {
                    minuto.replaceChildren(opcion('', 'Minutos'));
                    const fila = horasDelDia(diaElegido).find(([h]) => dos(h) === hora.value);
                    (fila ? fila[1] : []).forEach((m) => minuto.append(opcion(m, m)));
                    minuto.disabled = minuto.options.length <= 1;
                };

                const mostrarElegida = () => {
                    if (!oculto.value) return;
                    const f = new Date(oculto.value);
                    const texto = f.toLocaleDateString('es-CL', { weekday: 'long', day: 'numeric', month: 'long' }) + ', ' + oculto.value.slice(11, 16);
                    etiqueta.textContent = texto.charAt(0).toUpperCase() + texto.slice(1);
                    etiqueta.className = 'text-gray-900';
                };

                boton.addEventListener('click', () => panel.classList.toggle('hidden'));
                anterior.addEventListener('click', () => { mes = new Date(mes.getFullYear(), mes.getMonth() - 1, 1); dibujarCalendario(); });
                siguiente.addEventListener('click', () => { mes = new Date(mes.getFullYear(), mes.getMonth() + 1, 1); dibujarCalendario(); });
                dias.addEventListener('click', (e) => {
                    const b = e.target.closest('button[data-fecha]');
                    if (!b || b.disabled) return;
                    diaElegido = b.dataset.fecha;
                    oculto.value = '';
                    dibujarCalendario();
                    llenarHoras();
                });
                hora.addEventListener('change', llenarMinutos);
                minuto.addEventListener('change', () => {
                    if (!minuto.value) return;
                    oculto.value = `${diaElegido}T${hora.value}:${minuto.value}`;
                    mostrarElegida();
                    panel.classList.add('hidden');
                });
                document.addEventListener('pointerdown', (e) => {
                    if (!document.getElementById('selector-fecha').contains(e.target)) panel.classList.add('hidden');
                });
                document.getElementById('form-reserva').addEventListener('submit', (e) => {
                    if (!oculto.value) { e.preventDefault(); panel.classList.remove('hidden'); }
                });

                // si vuelve con error, se muestra la fecha que habia elegido
                if (oculto.value) {
                    diaElegido = oculto.value.slice(0, 10);
                    mes = new Date(diaElegido + 'T12:00'); mes.setDate(1);
                    mostrarElegida();
                }
                dibujarCalendario();
            })();
        </script>
    @endif
@endsection
