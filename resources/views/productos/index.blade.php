@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <h2 class="fw-bold">Productos</h2>

    @if(Auth::user()->role === 'admin')
    <a href="{{ route('productos.create') }}" class="btn btn-primary">
        + Agregar Producto
    </a>
    @endif
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Stock</th>
                    <th>Precio Compra</th>
                    <th>Precio Venta</th>
                    <th>Proveedor</th>
                    @if(Auth::user()->role === 'admin')
                    <th>Acciones</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @foreach ($productos as $producto)
                <tr>
                    <td>{{ $producto->id }}</td>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->stock }}</td>
                    <td>${{ number_format($producto->precio_compra,0,',','.') }}</td>
                    <td>${{ number_format($producto->precio_venta,0,',','.') }}</td>
                    <td>{{ $producto->proveedor->nombre ?? 'N/A' }}</td>

                    @if(Auth::user()->role === 'admin')
                    <td>
                        <a href="{{ route('productos.edit', $producto) }}" 
                           class="btn btn-warning btn-sm">Editar</a>

                        <form action="{{ route('productos.destroy', $producto) }}" 
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button 
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Eliminar producto?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $productos->links() }}

    </div>
</div>

@endsection
