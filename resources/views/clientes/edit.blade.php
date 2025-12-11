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
                       style="border-radius: 12px; padding: 12px 24px; transition: all 0.2s; border: 1px solid #dee2e6;"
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
                    <div class="card-header text-dark border-0 py-4" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);">
                        <div class="d-flex align-items-center">
                            <div class="p-3 rounded-circle me-3" style="background: rgba(255, 255, 255, 0.4);">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11 4H4C3.46957 4 2.96086 4.21071 2.58579 4.58579C2.21071 4.96086 2 5.46957 2 6V20C2 20.5304 2.21071 21.0391 2.58579 21.4142C2.96086 21.7893 3.46957 22 4 22H18C18.5304 22 19.0391 21.7893 19.4142 21.4142C19.7893 21.0391 20 20.5304 20 20V13" stroke="#333" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M18.5 2.50001C18.8978 2.10219 19.4374 1.87869 20 1.87869C20.5626 1.87869 21.1022 2.10219 21.5 2.50001C21.8978 2.89784 22.1213 3.4374 22.1213 4.00001C22.1213 4.56262 21.8978 5.10219 21.5 5.50001L12 15L8 16L9 12L18.5 2.50001Z" stroke="#333" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="mb-1 fw-bold" style="color: #333;">Editar Cliente</h4>
                                <p class="mb-0" style="font-size: 14px; color: #555;">Actualice los datos del cliente</p>
                            </div>
                        </div>
                    </div>

                    <!-- Body del card -->
                    <div class="card-body p-4 p-md-5 bg-light">
                        <div class="bg-white p-4 rounded-3 shadow-sm">
                            @include('clientes._form', [
                                'route' => route('clientes.update', $cliente),
                                'method' => 'PUT',
                                'cliente' => $cliente
                            ])
                        </div>
                    </div>
                </div>

                <!-- Footer informativo -->
                <div class="text-center mt-4">
                    <small class="text-muted">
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
        border-color: #fcb69f;
        box-shadow: 0 0 0 0.2rem rgba(252, 182, 159, 0.25);
    }

    .btn:active {
        transform: scale(0.98) !important;
    }
</style>
@endsection