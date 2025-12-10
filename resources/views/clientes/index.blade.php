@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <h2 class="fw-bold">Clientes</h2>

    @if(Auth::user()->role === 'admin')
    <a href="{{ route('clientes.create') }}" class="btn btn-primary">
        + Agregar Cliente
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
                @foreach ($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->id }}</td>
                    <td>{{ $cliente->nombre }} {{ $cliente->apellido }}</td>
                    <td>{{ $cliente->telefono }}</td>
                    <td>{{ $cliente->email }}</td>
                    <td>{{ $cliente->direccion }}</td>

                    @if(Auth::user()->role === 'admin')
                    <td>
                        <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-warning btn-sm">Editar</a>

                        <form action="{{ route('clientes.destroy', $cliente) }}" method="POST"
                            class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Eliminar cliente?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>

        </table>

        {{ $clientes->links() }}
    </div>
</div>

@endsection
