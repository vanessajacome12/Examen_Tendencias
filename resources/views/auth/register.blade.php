@extends('layouts.app')

@section('content')
<div class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="w-100 d-flex align-items-center justify-content-center px-3" style="max-height: 100vh; overflow-y: auto;">
        <div style="width: 100%; max-width: 900px;">
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="row g-0">
                    <!-- Panel lateral decorativo -->
                    <div class="col-md-5 d-none d-md-block" style="background: linear-gradient(180deg, #667eea 0%, #764ba2 100%); position: relative;">
                        <div class="h-100 d-flex flex-column justify-content-center align-items-center text-white p-5">
                            <div class="mb-4">
                                <svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="50" cy="50" r="45" stroke="white" stroke-width="3" fill="none"/>
                                    <path d="M50 25 L50 50 L65 65" stroke="white" stroke-width="4" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <h3 class="fw-bold mb-3 text-center">¡Únete a nosotros!</h3>
                            <p class="text-center mb-0" style="opacity: 0.9; font-size: 16px;">Crea tu cuenta y disfruta de todos los beneficios</p>
                        </div>
                    </div>
                    
                    <!-- Formulario -->
                    <div class="col-md-7">
                        <div class="card-body p-4 p-md-5">
                            <div class="text-center mb-4">
                                <h2 class="fw-bold mb-2" style="color: #667eea;">Registro</h2>
                                <p class="text-muted">Completa tus datos para comenzar</p>
                            </div>

                            <form method="POST" action="{{ route('register') }}">
                                @csrf
                                
                                <!-- Nombre -->
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-semibold" style="color: #333;">
                                        {{ __('Name') }}
                                    </label>
                                    <div class="input-group" style="border-radius: 10px; overflow: hidden;">
                                        <span class="input-group-text bg-light border-0 px-3">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="12" cy="8" r="4" stroke="#6c757d" stroke-width="2"/>
                                                <path d="M6 21C6 17.134 8.686 14 12 14C15.314 14 18 17.134 18 21" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                        </span>
                                        <input id="name" type="text" 
                                            class="form-control border-0 bg-light ps-2 @error('name') is-invalid @enderror" 
                                            name="name" value="{{ old('name') }}" 
                                            required autocomplete="name" autofocus
                                            style="padding: 12px; font-size: 15px;">
                                        @error('name')
                                            <div class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold" style="color: #333;">
                                        {{ __('Email Address') }}
                                    </label>
                                    <div class="input-group" style="border-radius: 10px; overflow: hidden;">
                                        <span class="input-group-text bg-light border-0 px-3">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="3" y="5" width="18" height="14" rx="2" stroke="#6c757d" stroke-width="2"/>
                                                <path d="M3 7L12 13L21 7" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                        </span>
                                        <input id="email" type="email" 
                                            class="form-control border-0 bg-light ps-2 @error('email') is-invalid @enderror" 
                                            name="email" value="{{ old('email') }}" 
                                            required autocomplete="email"
                                            style="padding: 12px; font-size: 15px;">
                                        @error('email')
                                            <div class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Password -->
                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold" style="color: #333;">
                                        {{ __('Password') }}
                                    </label>
                                    <div class="input-group" style="border-radius: 10px; overflow: hidden;">
                                        <span class="input-group-text bg-light border-0 px-3">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="3" y="11" width="18" height="11" rx="2" stroke="#6c757d" stroke-width="2"/>
                                                <path d="M7 11V7C7 4.23858 9.23858 2 12 2C14.7614 2 17 4.23858 17 7V11" stroke="#6c757d" stroke-width="2"/>
                                            </svg>
                                        </span>
                                        <input id="password" type="password" 
                                            class="form-control border-0 bg-light ps-2 @error('password') is-invalid @enderror" 
                                            name="password" required autocomplete="new-password"
                                            style="padding: 12px; font-size: 15px;">
                                        @error('password')
                                            <div class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Confirmar Password -->
                                <div class="mb-4">
                                    <label for="password-confirm" class="form-label fw-semibold" style="color: #333;">
                                        {{ __('Confirm Password') }}
                                    </label>
                                    <div class="input-group" style="border-radius: 10px; overflow: hidden;">
                                        <span class="input-group-text bg-light border-0 px-3">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="3" y="11" width="18" height="11" rx="2" stroke="#6c757d" stroke-width="2"/>
                                                <path d="M7 11V7C7 4.23858 9.23858 2 12 2C14.7614 2 17 4.23858 17 7V11" stroke="#6c757d" stroke-width="2"/>
                                                <circle cx="12" cy="16" r="1.5" fill="#6c757d"/>
                                            </svg>
                                        </span>
                                        <input id="password-confirm" type="password" 
                                            class="form-control border-0 bg-light ps-2" 
                                            name="password_confirmation" required autocomplete="new-password"
                                            style="padding: 12px; font-size: 15px;">
                                    </div>
                                </div>

                                <!-- Botón de registro -->
                                <div class="d-grid mb-3">
                                    <button type="submit" class="btn btn-lg fw-semibold" 
                                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                                               border: none; 
                                               border-radius: 10px; 
                                               color: white;
                                               padding: 14px;
                                               font-size: 17px;
                                               transition: transform 0.2s, box-shadow 0.2s;"
                                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(102, 126, 234, 0.4)';" 
                                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                        {{ __('Register') }}
                                    </button>
                                </div>

                                <!-- Link a login -->
                                <div class="text-center">
                                    <p class="text-muted mb-0">
                                        ¿Ya tienes cuenta? 
                                        <a href="{{ route('login') }}" 
                                           class="fw-semibold text-decoration-none" 
                                           style="color: #667eea; transition: color 0.2s;"
                                           onmouseover="this.style.color='#764ba2'" 
                                           onmouseout="this.style.color='#667eea'">
                                            Inicia sesión aquí
                                        </a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body, html {
        height: 100%;
        margin: 0;
        padding: 0;
        overflow: hidden;
    }
    
    #app {
        height: 100%;
        overflow: hidden;
    }
    
    main {
        height: 100%;
        overflow: hidden;
    }
    
    .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        background-color: #fff !important;
    }
    
    .input-group-text {
        background-color: #f8f9fa !important;
    }
    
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
    
    .btn:active {
        transform: scale(0.98) !important;
    }
</style>
@endsection