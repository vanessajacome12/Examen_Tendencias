@extends('layouts.app')

@section('content')

<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0">Editar Cliente</h4>
    </div>

    <div class="card-body">
        @include('clientes._form', [
            'route' => route('clientes.update', $cliente),
            'method' => 'PUT',
            'cliente' => $cliente
        ])
    </div>
</div>

@endsection
