@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Ventas</h2>

    @if(Auth::user()->role === 'admin')
        <a href="{{ route('ventas.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Registrar Venta
        </a>
    @endif
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Total</th>
                    <th>Fecha</th>
                   
                    @if(Auth::user()->role === 'admin')
                        <th>Acciones</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @foreach ($ventas as $venta)
                    <tr>
                        <td>{{ $venta->id }}</td>
                        <td>{{ $venta->cliente->nombre }} {{ $venta->cliente->apellido }}</td>
                        <td>{{ $venta->producto->nombre }}</td>

                        <td>
                            <span class="badge bg-primary">
                                {{ $venta->cantidad }}
                            </span>
                        </td>

                        <td class="fw-bold text-success">
                            ${{ number_format($venta->total, 0, ',', '.') }}
                        </td>

                        <td>{{ $venta->fecha }}</td>

                        @if(Auth::user()->role === 'admin')
                            <td>
                                <form action="{{ route('ventas.destroy', $venta) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Eliminar esta venta?')">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        @endif

                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $ventas->links() }}
    </div>
</div>

@endsection
