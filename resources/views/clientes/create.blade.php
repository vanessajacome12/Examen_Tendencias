@extends('layouts.app')

@section('content')
<div style="min-height: calc(100vh - 56px); padding-top: 2rem; padding-bottom: 2rem;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <!-- Header con botón volver -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a href="{{ route('clientes.index') }}" 
                       class="btn btn-light btn-lg shadow-sm" 
                       style="border-radius: 12px; padding: 12px 24px; transition: all 0.2s;"
                       onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.15)';" 
                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)';">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px; vertical-align: middle;">
                            <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Volver
                    </a>
                </div>

                <!-- Card principal -->
                <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden; animation: fadeInUp 0.6s ease-out;">
                    <!-- Header del card -->
                    <div class="card-header text-white border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="d-flex align-items-center">
                            <div class="p-3 rounded-circle me-3" style="background: rgba(255, 255, 255, 0.2);">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16 21V19C16 17.9391 15.5786 16.9217 14.8284 16.1716C14.0783 15.4214 13.0609 15 12 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="8.5" cy="7" r="4" stroke="white" stroke-width="2"/>
                                    <path d="M20 8V14M23 11H17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="mb-1 fw-bold">Agregar Nuevo Cliente</h4>
                                <p class="mb-0 opacity-75" style="font-size: 14px;">Complete los datos del cliente</p>
                            </div>
                        </div>
                    </div>

                    <!-- Body del card -->
                    <div class="card-body p-4 p-md-5">
                        @include('clientes._form', [
                            'route' => route('clientes.store'),
                            'method' => 'POST'
                        ])
                    </div>
                </div>

                <!-- Footer informativo -->
                <div class="text-center mt-4">
                    <small class="text-white opacity-75">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle; margin-right: 4px;">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                            <path d="M12 16V12M12 8H12.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        Los campos marcados con * son obligatorios
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .card {
        transition: transform 0.3s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        transition: all 0.2s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    }

    .btn-primary:active {
        transform: scale(0.98);
    }
</style>
@endsection