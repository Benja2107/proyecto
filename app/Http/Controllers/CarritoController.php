<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use App\Models\Insumo;
use App\Models\Reserva;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

// el carro se guarda en la sesion como [id del insumo => cantidad]
class CarritoController extends Controller
{
    public function index(Request $request)
    {
        $carro = $request->session()->get('carro', []);
        $insumos = Insumo::whereIn('id', array_keys($carro))->get()->keyBy('id');

        // si algun insumo ya no existe se saca del carro
        $carro = array_intersect_key($carro, $insumos->all());
        $request->session()->put('carro', $carro);

        return view('carrito', [
            'lineas' => collect($carro)->map(fn ($cantidad, $id) => ['insumo' => $insumos[$id], 'cantidad' => $cantidad]),
            'total' => array_sum($carro),
            'carreras' => Carrera::orderBy('nombre')->get(),
        ]);
    }

    public function agregar(Request $request, Insumo $insumo)
    {
        $cantidad = (int) $request->validate(['cantidad' => ['required', 'integer', 'min:1']])['cantidad'];
        $carro = $request->session()->get('carro', []);
        $nueva = ($carro[$insumo->id] ?? 0) + $cantidad;

        if ($error = $this->revisar($carro, $insumo, $nueva)) {
            return back()->withErrors(['cantidad' => $error]);
        }

        $carro[$insumo->id] = $nueva;
        $request->session()->put('carro', $carro);

        return redirect('/')->with('exito', "Agregado al carro: {$cantidad} de {$insumo->nombre}.");
    }

    public function actualizar(Request $request, Insumo $insumo)
    {
        $cantidad = (int) $request->validate(['cantidad' => ['required', 'integer', 'min:0']])['cantidad'];
        $carro = $request->session()->get('carro', []);

        if ($cantidad === 0) {
            unset($carro[$insumo->id]);
        } elseif ($error = $this->revisar($carro, $insumo, $cantidad)) {
            return back()->withErrors(['carro' => $error]);
        } else {
            $carro[$insumo->id] = $cantidad;
        }

        $request->session()->put('carro', $carro);

        return back();
    }

    public function quitar(Request $request, Insumo $insumo)
    {
        $carro = $request->session()->get('carro', []);
        unset($carro[$insumo->id]);
        $request->session()->put('carro', $carro);

        return back();
    }

    public function confirmar(Request $request)
    {
        $datos = $request->validate([
            'carrera_id' => ['required', 'exists:carreras,id'],
            'ramo' => ['required', 'string', 'max:120'],
            'fecha_necesitada' => ['required', 'date_format:Y-m-d\TH:i'],
        ], [
            'carrera_id.required' => 'Selecciona la carrera.',
            'ramo.required' => 'Escribe el nombre del ramo.',
            'fecha_necesitada.required' => 'Elige para cuándo lo necesitas.',
            'fecha_necesitada.date_format' => 'La fecha no es válida.',
        ]);

        $fecha = Carbon::createFromFormat('Y-m-d\TH:i', $datos['fecha_necesitada']);
        if ($error = Reserva::errorDeHorario($fecha)) {
            return back()->withInput()->withErrors(['fecha_necesitada' => $error]);
        }

        $carro = $request->session()->get('carro', []);
        if (! $carro) {
            return back()->withErrors(['carro' => 'Tu carro está vacío.']);
        }
        if (array_sum($carro) > Reserva::LIMITE) {
            return back()->withInput()->withErrors(['carro' => 'Máximo ' . Reserva::LIMITE . ' unidades por reserva.']);
        }

        try {
            $reserva = DB::transaction(function () use ($carro, $datos, $fecha, $request) {
                $reserva = Reserva::create([
                    'user_id' => $request->user()->id,
                    'carrera_id' => $datos['carrera_id'],
                    'ramo' => trim($datos['ramo']),
                    'fecha_necesitada' => $fecha,
                ]);

                foreach ($carro as $id => $cantidad) {
                    // descuenta solo si todavia alcanza el stock, si no se deshace todo
                    $ok = Insumo::whereKey($id)->where('stock', '>=', $cantidad)->decrement('stock', $cantidad);
                    if (! $ok) {
                        throw new \RuntimeException(Insumo::withTrashed()->find($id)?->nombre ?? 'un insumo');
                    }

                    Solicitud::create([
                        'reserva_id' => $reserva->id,
                        'insumo_id' => $id,
                        'user_id' => $request->user()->id,
                        'cantidad' => $cantidad,
                    ]);
                }

                return $reserva;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['carro' => "Ya no queda stock suficiente de «{$e->getMessage()}». Ajusta la cantidad."]);
        }

        $request->session()->forget('carro');

        return redirect('/reservas')->with('exito', "Reserva #{$reserva->id} confirmada para el " . $fecha->format('d-m-Y \a \l\a\s H:i') . '.');
    }

    // valida stock y limite antes de cambiar una cantidad
    private function revisar(array $carro, Insumo $insumo, int $cantidad): ?string
    {
        if ($cantidad > $insumo->stock) {
            return "Solo quedan {$insumo->stock} unidades de {$insumo->nombre}.";
        }

        $total = array_sum($carro) - ($carro[$insumo->id] ?? 0) + $cantidad;
        if ($total > Reserva::LIMITE) {
            return 'Máximo ' . Reserva::LIMITE . ' unidades por reserva (ya tienes ' . array_sum($carro) . ' en el carro).';
        }

        return null;
    }
}
