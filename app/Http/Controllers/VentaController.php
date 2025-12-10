<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ventas = Venta::with(['cliente', 'producto'])
                ->orderBy('fecha', 'desc')
                ->paginate(10);

        return view('ventas.index', compact('ventas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::all();
        $productos = Producto::all();

        return view('ventas.create', compact('clientes', 'productos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'cliente_id' => 'required',
        'producto_id' => 'required',
        'cantidad' => 'required|integer|min:1',
        'total' => 'required|numeric'
    ]);

    // Registrar venta
    $venta = Venta::create($request->all());

    // Descontar stock del producto
    $producto = Producto::find($request->producto_id);
    $producto->stock -= $request->cantidad;
    $producto->save();

    return redirect()->route('ventas.index')
        ->with('success', 'Venta registrada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Venta $venta)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Venta $venta)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Venta $venta)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Venta $venta)
    {
        $venta->delete();

        return redirect()->route('ventas.index')
        ->with('success', 'Venta eliminada');
    }
}
