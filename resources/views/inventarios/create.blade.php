@extends('layouts.app')

@section('content')

<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Registrar Movimiento</h4>
    </div>

    <div class="card-body">
        @include('inventarios._form', [
            'route' => route('inventarios.store'),
            'method' => 'POST'
        ])
    </div>
</div>

@endsection
