@extends('layouts.app')

@section('content')
<div class="min-vh-100 d-flex align-items-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-lg" style="border-radius: 20px;">
                    <div class="card-body p-5 text-center">
                        <!-- Icono de email -->
                        <div class="mb-4">
                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center" 
                                 style="width: 100px; height: 100px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="bi bi-envelope-check fs-1 text-white"></i>
                            </div>
                        </div>

                        <!-- Título -->
                        <h2 class="fw-bold mb-3" style="color: #667eea;">
                            {{ __('Verify Your Email Address') }}
                        </h2>

                        <!-- Mensaje de éxito si se reenvió -->
                        @if (session('resent'))
                            <div class="alert alert-success border-0 shadow-sm mb-4" 
                                 style="border-radius: 12px; background-color: #d4edda;">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                {{ __('A fresh verification link has been sent to your email address.') }}
                            </div>
                        @endif

                        <!-- Mensaje principal -->
                        <div class="mb-4">
                            <p class="text-muted mb-3" style="font-size: 1.1rem;">
                                {{ __('Before proceeding, please check your email for a verification link.') }}
                            </p>
                            
                            <div class="p-4 rounded-3" style="background-color: #f8f9fa;">
                                <i class="bi bi-info-circle me-2" style="color: #667eea;"></i>
                                <span class="text-secondary">
                                    Revisa tu bandeja de entrada y la carpeta de spam
                                </span>
                            </div>
                        </div>

                        <!-- Separador -->
                        <div class="d-flex align-items-center my-4">
                            <hr class="flex-grow-1">
                            <span class="px-3 text-muted small">{{ __('If you did not receive the email') }}</span>
                            <hr class="flex-grow-1">
                        </div>

                        <!-- Formulario para reenviar -->
                        <form method="POST" action="{{ route('verification.resend') }}">
                            @csrf
                            <button type="submit" 
                                    class="btn btn-lg fw-semibold w-100" 
                                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                                           border: none; 
                                           border-radius: 12px; 
                                           color: white;
                                           padding: 14px;
                                           transition: all 0.3s;">
                                <i class="bi bi-arrow-clockwise me-2"></i>
                                {{ __('click here to request another') }}
                            </button>
                        </form>

                        <!-- Link adicional -->
                        <div class="mt-4">
                            <a href="{{ route('logout') }}" 
                               class="text-decoration-none text-muted"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Cerrar sesión
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Texto de ayuda -->
                <div class="text-center mt-4">
                    <p class="text-white" style="opacity: 0.9;">
                        <i class="bi bi-shield-check me-2"></i>
                        Este paso de verificación ayuda a proteger tu cuenta
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Animación del icono */
    .bi-envelope-check {
        animation: pulse 2s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.1);
        }
    }
    
    /* Hover en el botón */
    button[type="submit"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    }
    
    /* Animación de entrada */
    .card {
        animation: fadeInUp 0.6s ease-out;
    }
    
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
</style>
@endsection