@extends('layouts.app')

@section('content')

<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0">Editar Proveedor</h4>
    </div>

    <div class="card-body">
        @include('proveedores._form', [
            'route' => route('proveedores.update', $proveedor->id),
            'method' => 'PUT',
            'proveedor' => $proveedor
        ])
    </div>
</div>

@endsection
