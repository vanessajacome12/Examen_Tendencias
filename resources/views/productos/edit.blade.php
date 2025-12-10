@extends('layouts.app')

@section('content')

<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0">Editar Producto</h4>
    </div>

    <div class="card-body">
        @include('productos._form', [
            'route' => route('productos.update', $producto),
            'method' => 'PUT',
            'producto' => $producto
        ])
    </div>
</div>

@endsection
