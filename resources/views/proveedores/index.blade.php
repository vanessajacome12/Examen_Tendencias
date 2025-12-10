@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <h2 class="fw-bold">Proveedores</h2>

    @if(Auth::user()->role === 'admin')
    <a href="{{ route('proveedores.create') }}" class="btn btn-primary">
        + Agregar Proveedor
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
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Dirección</th>
                    @if(Auth::user()->role === 'admin')
                    <th>Acciones</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @foreach ($proveedores as $prov)
                <tr>
                    <td>{{ $prov->id }}</td>
                    <td>{{ $prov->nombre }}</td>
                    <td>{{ $prov->telefono }}</td>
                    <td>{{ $prov->email }}</td>
                    <td>{{ $prov->direccion }}</td>

                    @if(Auth::user()->role === 'admin')
                    <td>
                        <a href="{{ route('proveedores.edit', $prov->id) }}" 
                           class="btn btn-warning btn-sm">Editar</a>

                        <form action="{{ route('proveedores.destroy', $prov->id) }}" 
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button 
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Eliminar proveedor?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $proveedores->links() }}

    </div>
</div>

@endsection
