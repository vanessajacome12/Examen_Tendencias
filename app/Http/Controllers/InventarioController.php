<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use Illuminate\Http\Request;
use App\Models\Producto;

class InventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $movimientos = Inventario::with('producto')
        ->orderBy('fecha', 'desc')
        ->paginate(10);

    return view('inventarios.index', compact('movimientos'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $productos = Producto::all();
        return view('inventarios.create', compact('productos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'producto_id' => 'required',
        'tipo_movimiento' => 'required|in:entrada,salida',
        'cantidad' => 'required|integer|min:1',
        'fecha' => 'required',
        ]);

        // Registrar movimiento
        $mov = Inventario::create($request->all());

        // Actualizar stock
        $producto = Producto::find($request->producto_id);

        if ($request->tipo_movimiento === 'entrada') {
            $producto->stock += $request->cantidad;
        } else {
            $producto->stock -= $request->cantidad;
            if ($producto->stock < 0) $producto->stock = 0;
        }

        $producto->save();

        return redirect()->route('inventarios.index')
            ->with('success', 'Movimiento registrado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Inventario $inventario)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inventario $inventario)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inventario $inventario)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inventario $inventario)
    {
        //
    }
}
