@extends('layouts.app')

@section('content')

<div class="card shadow-sm col-md-10 mx-auto">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Registrar Venta</h4>
    </div>

    <div class="card-body">
        @include('ventas._form', [
            'route' => route('ventas.store'),
            'method' => 'POST'
        ])
    </div>
</div>

@endsection
