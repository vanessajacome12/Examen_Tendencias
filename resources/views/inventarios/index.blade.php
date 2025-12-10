@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Historial de Inventario</h2>

    @if(Auth::user()->role === 'admin')
        <a href="{{ route('inventarios.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nuevo Movimiento
        </a>
    @endif
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Descripción</th>
                    <th>Fecha</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($movimientos as $mov)
                    <tr>
                        <td>{{ $mov->id }}</td>
                        <td>{{ $mov->producto->nombre }}</td>

                        <td>
                            @if($mov->tipo_movimiento === 'entrada')
                                <span class="badge bg-success">Entrada</span>
                            @else
                                <span class="badge bg-danger">Salida</span>
                            @endif
                        </td>

                        <td class="fw-bold">
                            {{ $mov->cantidad }}
                        </td>

                        <td>{{ $mov->descripcion }}</td>
                        <td>{{ $mov->fecha }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $movimientos->links() }}
    </div>
</div>

@endsection
