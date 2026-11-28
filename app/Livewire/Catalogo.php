<?php

namespace App\Livewire;

use App\Models\Insumo;
use App\Models\Reserva;
use Livewire\Component;

class Catalogo extends Component
{
    public $buscar = '';
    public $areasSeleccionadas = [];
    public $filtroFungible = 'todos';
    public $filtroStock = 'todos'; // todos | disponible | poco | agotado | reponer
    public $ordenarPor = 'nombre_asc';

    // Cantidad de artículos que se muestran inicialmente
    public $limite = 24;

    // Cuando el usuario busca o filtra, reiniciamos la vista a los primeros 24
    public function updated($propertyName)
    {
        if (in_array($propertyName, ['buscar', 'areasSeleccionadas', 'filtroFungible', 'filtroStock', 'ordenarPor'])) {
            $this->limite = 24;
        }
    }

    // muestra los que hay que reponer, de menor a mayor stock
    public function verPorReponer(string $estado = 'reponer')
    {
        $this->filtroStock = $estado;
        $this->ordenarPor = 'menor_stock';
        $this->limite = 24;
    }

    // boton limpiar filtros
    public function limpiarFiltros()
    {
        $this->reset('buscar', 'areasSeleccionadas', 'filtroFungible', 'filtroStock', 'limite');
    }

    // Función que se ejecuta al apretar "Cargar más artículos"
    public function cargarMas()
    {
        $this->limite += 24;
    }

    public function render()
    {
        // Los insumos vienen de la tabla "insumos" (se cargan desde el Excel con: php artisan insumos:importar)
        $consulta = Insumo::query()
            ->when($this->areasSeleccionadas, fn ($q, $areas) => $q->whereIn('area_codigo', $areas))
            ->when(filled($this->buscar), function ($q) {
                $q->where(fn ($w) => $w
                    ->where('nombre', 'like', "%{$this->buscar}%")
                    ->orWhere('estante', 'like', "%{$this->buscar}%")
                    ->orWhere('sku', 'like', "%{$this->buscar}%"));
            })
            ->when($this->filtroFungible === 'fungibles', fn ($q) => $q->where('fungible', true))
            ->when($this->filtroFungible === 'no_fungibles', fn ($q) => $q->where('fungible', false))
            ->segunStock($this->filtroStock);

        $totalResultados = $consulta->count();

        $consulta = match ($this->ordenarPor) {
            'mayor_stock' => $consulta->orderByDesc('stock')->orderBy('id'),
            'menor_stock' => $consulta->orderBy('stock')->orderBy('id'),
            'nombre_asc' => $consulta->orderByRaw('LOWER(nombre)')->orderBy('id'),
            default => $consulta->orderBy('id'),
        };

        return view('livewire.catalogo', [
            'insumos' => $consulta->limit($this->limite)->get(),
            'totalResultados' => $totalResultados,
            'totalInsumos' => Insumo::count(),
            // para el aviso de stock
            'cantidadPoco' => Insumo::segunStock('poco')->count(),
            'cantidadAgotados' => Insumo::segunStock('agotado')->count(),
            // para el encabezado
            'unidadesCarro' => array_sum(session('carro', [])),
            'reservasPendientes' => Reserva::where('estado', 'pendiente')->count(),
            // conteos de la barra lateral
            'conteoAreas' => Insumo::selectRaw('area_codigo, count(*) as n')->groupBy('area_codigo')->pluck('n', 'area_codigo'),
            'cantidadFungibles' => Insumo::where('fungible', true)->count(),
            'hayFiltros' => filled($this->buscar) || $this->areasSeleccionadas || $this->filtroFungible !== 'todos' || $this->filtroStock !== 'todos',
        ]);
    }
}
