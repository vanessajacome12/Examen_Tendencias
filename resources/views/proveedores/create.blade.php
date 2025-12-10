@extends('layouts.app')

@section('content')

<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Agregar Proveedor</h4>
    </div>

    <div class="card-body">
        @include('proveedores._form', [
            'route' => route('proveedores.store'),
            'method' => 'POST',
            'proveedor' => null
        ])
    </div>
</div>

@endsection
