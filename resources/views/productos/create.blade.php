@extends('layouts.app')

@section('content')

<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Agregar Producto</h4>
    </div>

    <div class="card-body">
        @include('productos._form', [
            'route' => route('productos.store'),
            'method' => 'POST',
            'producto' => null
        ])
    </div>
</div>

@endsection
