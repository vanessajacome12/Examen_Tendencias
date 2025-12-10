@extends('layouts.app')

@section('content')

<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Agregar Cliente</h4>
    </div>

    <div class="card-body">
        @include('clientes._form', [
            'route' => route('clientes.store'),
            'method' => 'POST'
        ])
    </div>
</div>

@endsection
