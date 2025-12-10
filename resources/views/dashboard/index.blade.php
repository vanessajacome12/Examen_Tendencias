@extends('layouts.app')

@section('content')

<h2 class="fw-bold mb-4">Dashboard</h2>

{{-- Tarjetas con indicadores --}}
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-primary text-white">
            <div class="card-body">
                <h5>Total Productos</h5>
                <h2 class="fw-bold">{{ $totalProductos }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-danger text-white">
            <div class="card-body">
                <h5>Stock Bajo</h5>
                <h2 class="fw-bold">{{ $stockBajo }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-warning text-dark">
            <div class="card-body">
                <h5>Ventas Hoy</h5>
                <h2 class="fw-bold">{{ $ventasHoy }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-success text-white">
            <div class="card-body">
                <h5>Ingresos Hoy</h5>
                <h2 class="fw-bold">${{ number_format($ingresosHoy, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>

</div>

{{-- Últimas ventas --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Últimas 5 Ventas</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Cliente</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Total</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ultimasVentas as $venta)
                    <tr>
                        <td>{{ $venta->cliente->nombre }} {{ $venta->cliente->apellido }}</td>
                        <td>{{ $venta->producto->nombre }}</td>
                        <td>{{ $venta->cantidad }}</td>
                        <td class="fw-bold text-success">
                            ${{ number_format($venta->total, 0, ',', '.') }}
                        </td>
                        <td>{{ $venta->fecha }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Últimos movimientos de inventario --}}
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Últimos 5 Movimientos de Inventario</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Producto</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Descripción</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ultimosMovimientos as $mov)
                    <tr>
                        <td>{{ $mov->producto->nombre }}</td>

                        <td>
                            @if($mov->tipo_movimiento == 'entrada')
                                <span class="badge bg-success">Entrada</span>
                            @else
                                <span class="badge bg-danger">Salida</span>
                            @endif
                        </td>

                        <td>{{ $mov->cantidad }}</td>
                        <td>{{ $mov->descripcion }}</td>
                        <td>{{ $mov->fecha }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
