<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\Inventario;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = Carbon::today();

        // Indicadores
        $totalProductos = Producto::count();
        $stockBajo = Producto::where('stock', '<=', 5)->count();

        $ventasHoy = Venta::whereDate('fecha', $hoy)->count();
        $ingresosHoy = Venta::whereDate('fecha', $hoy)->sum('total');

        // Tablas resumen
        $ultimasVentas = Venta::with('cliente', 'producto')
                            ->orderBy('fecha', 'desc')
                            ->take(5)
                            ->get();

        $ultimosMovimientos = Inventario::with('producto')
                            ->orderBy('fecha', 'desc')
                            ->take(5)
                            ->get();

        return view('dashboard.index', compact(
            'totalProductos',
            'stockBajo',
            'ventasHoy',
            'ingresosHoy',
            'ultimasVentas',
            'ultimosMovimientos'
        ));
    }
}

