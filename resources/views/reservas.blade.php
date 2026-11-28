@extends('layouts.pagina')

@section('titulo', $encargado ? 'Reservas' : 'Mis reservas')

@section('contenido')
    @php
        $colores = [
            'pendiente' => 'bg-amber-50 text-amber-700',
            'entregada' => 'bg-blue-50 text-blue-700',
            'devuelta' => 'bg-green-50 text-green-700',
            'cancelada' => 'bg-gray-100 text-gray-500',
        ];
        $pestanas = ['pendiente' => 'Pendientes', 'entregada' => 'Entregadas', 'devuelta' => 'Devueltas', 'cancelada' => 'Canceladas', 'todas' => 'Todas'];
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ $encargado ? 'Reservas' : 'Mis reservas' }}</h1>
        <p class="text-sm text-gray-500 mt-1">
            {{ $encargado ? 'Entrega los insumos y registra las devoluciones.' : 'Revisa el estado de tus reservas.' }}
        </p>
    </div>

    <!-- Pestañas por estado -->
    <nav class="flex gap-2 overflow-x-auto pb-2 mb-4">
        @foreach($pestanas as $valor => $texto)
            @php($n = $valor === 'todas' ? $conteo->sum() : ($conteo[$valor] ?? 0))
            <a href="{{ url('/reservas?estado=' . $valor) }}"
               class="whitespace-nowrap px-4 py-2 rounded-full text-sm font-semibold border {{ $estado === $valor ? 'bg-[#D6092C] text-white border-[#D6092C]' : 'bg-white text-gray-700 border-gray-200 hover:border-red-300' }}">
                {{ $texto }} <span class="{{ $estado === $valor ? 'text-white/80' : 'text-gray-400' }}">{{ $n }}</span>
            </a>
        @endforeach
    </nav>

    @forelse($reservas as $reserva)
        <article class="bg-white border border-gray-200 rounded-xl mb-4">
            <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-start justify-between gap-3 border-b border-gray-100">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-bold text-gray-900">Reserva #{{ $reserva->id }}</h2>
                        <span class="text-[11px] font-bold uppercase tracking-wide px-2.5 py-0.5 rounded-full {{ $colores[$reserva->estado] ?? '' }}">
                            {{ \App\Models\Reserva::ESTADOS[$reserva->estado] ?? $reserva->estado }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">{{ $reserva->asignatura }} · {{ $reserva->carrera->nombre }}</p>
                    @if($encargado)
                        <p class="text-xs text-gray-500 mt-0.5">Docente: <span class="font-semibold text-gray-700">{{ $reserva->user->name }}</span></p>
                    @endif
                </div>
                <div class="sm:text-right">
                    <p class="text-xs text-gray-500">Para el</p>
                    <p class="font-semibold text-gray-900">{{ \Illuminate\Support\Str::ucfirst($reserva->fecha_necesitada->locale('es')->isoFormat('dddd D [de] MMMM, HH:mm')) }}</p>
                </div>
            </div>

            <ul class="px-5 py-3 text-sm divide-y divide-gray-50">
                @foreach($reserva->solicitudes as $linea)
                    <li class="py-1.5 flex justify-between gap-3">
                        <span class="text-gray-700">{{ $linea->insumo?->nombre ?? 'Insumo eliminado' }}</span>
                        <span class="font-semibold text-gray-900 whitespace-nowrap">{{ $linea->cantidad }} u.</span>
                    </li>
                @endforeach
            </ul>

            <div class="px-5 py-3 bg-gray-50 rounded-b-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p class="text-xs text-gray-500">Pedida el {{ $reserva->created_at->format('d-m-Y H:i') }} · {{ $reserva->totalUnidades() }} unidades</p>

                <div class="flex gap-2">
                    @if($reserva->estado === 'pendiente')
                        <form method="POST" action="{{ url('/reservas/' . $reserva->id . '/cancelar') }}" onsubmit="return confirm('¿Cancelar la reserva #{{ $reserva->id }}? Los insumos vuelven al stock.');">
                            @csrf
                            <button class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-semibold text-gray-700 hover:bg-white">Cancelar</button>
                        </form>
                    @endif
                    @if($encargado && $reserva->estado === 'pendiente')
                        <form method="POST" action="{{ url('/reservas/' . $reserva->id . '/entregar') }}">
                            @csrf
                            <button class="px-4 py-2 rounded-lg bg-[#D6092C] hover:bg-[#b5071f] text-white text-sm font-bold">Entregar</button>
                        </form>
                    @endif
                    @if($encargado && $reserva->estado === 'entregada')
                        <form method="POST" action="{{ url('/reservas/' . $reserva->id . '/devolver') }}" onsubmit="return confirm('¿Registrar la devolución? Los insumos no fungibles vuelven al stock.');">
                            @csrf
                            <button class="px-4 py-2 rounded-lg bg-[#D6092C] hover:bg-[#b5071f] text-white text-sm font-bold">Marcar devuelta</button>
                        </form>
                    @endif
                </div>
            </div>
        </article>
    @empty
        <div class="bg-white border border-gray-200 rounded-xl py-14 text-center">
            <p class="font-semibold text-gray-700">No hay reservas {{ $estado !== 'todas' ? 'en este estado' : '' }}</p>
            @unless($encargado)
                <a href="{{ url('/') }}" class="mt-4 inline-block text-sm font-semibold text-[#D6092C] hover:underline">Ir al catálogo</a>
            @endunless
        </div>
    @endforelse

    {{ $reservas->links() }}
@endsection
