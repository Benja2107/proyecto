<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// el docente ve sus reservas, el encargado ve todas y las gestiona
class ReservaController extends Controller
{
    public function index(Request $request)
    {
        $encargado = $request->user()->can('encargado');
        $estado = $request->query('estado', $encargado ? 'pendiente' : 'todas');

        $reservas = Reserva::with(['user', 'carrera', 'solicitudes.insumo'])
            ->when(! $encargado, fn ($q) => $q->where('user_id', $request->user()->id))
            ->when(isset(Reserva::ESTADOS[$estado]), fn ($q) => $q->where('estado', $estado))
            ->orderBy('fecha_necesitada', $estado === 'pendiente' ? 'asc' : 'desc')
            ->paginate(15)
            ->withQueryString();

        // cuantas hay en cada estado, para las pestañas
        $conteo = Reserva::query()
            ->when(! $encargado, fn ($q) => $q->where('user_id', $request->user()->id))
            ->selectRaw('estado, count(*) as n')->groupBy('estado')->pluck('n', 'estado');

        return view('reservas', compact('reservas', 'estado', 'conteo', 'encargado'));
    }

    public function entregar(Reserva $reserva)
    {
        abort_unless($reserva->estado === 'pendiente', 422);
        $reserva->update(['estado' => 'entregada']);

        return back()->with('exito', "Reserva #{$reserva->id} marcada como entregada.");
    }

    public function devolver(Reserva $reserva)
    {
        abort_unless($reserva->estado === 'entregada', 422);

        // vuelve al stock lo que no es fungible (lo fungible se gasta)
        DB::transaction(function () use ($reserva) {
            foreach ($reserva->solicitudes as $linea) {
                if ($linea->insumo && ! $linea->insumo->fungible) {
                    Insumo::withTrashed()->whereKey($linea->insumo_id)->increment('stock', $linea->cantidad);
                }
            }
            $reserva->update(['estado' => 'devuelta']);
        });

        return back()->with('exito', "Reserva #{$reserva->id} devuelta. El stock se actualizó.");
    }

    public function cancelar(Request $request, Reserva $reserva)
    {
        // el docente solo puede cancelar las suyas
        abort_unless($request->user()->can('encargado') || $reserva->user_id === $request->user()->id, 403);
        abort_unless($reserva->estado === 'pendiente', 422);

        DB::transaction(function () use ($reserva) {
            foreach ($reserva->solicitudes as $linea) {
                Insumo::withTrashed()->whereKey($linea->insumo_id)->increment('stock', $linea->cantidad);
            }
            $reserva->update(['estado' => 'cancelada']);
        });

        return back()->with('exito', "Reserva #{$reserva->id} cancelada. Los insumos volvieron al stock.");
    }
}
