@extends('layouts.app')

@section('content')
<div class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="w-100 d-flex align-items-center justify-content-center px-3">
        <div style="width: 100%; max-width: 500px;">
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <!-- Header con logo/icono -->
                <div class="card-header text-white text-center py-5 border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="mb-3">
                        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="12" r="10" stroke="white" stroke-width="2"/>
                            <path d="M12 12C13.6569 12 15 10.6569 15 9C15 7.34315 13.6569 6 12 6C10.3431 6 9 7.34315 9 9C9 10.6569 10.3431 12 12 12Z" stroke="white" stroke-width="2"/>
                            <path d="M6 18C6 15.7909 7.79086 14 10 14H14C16.2091 14 18 15.7909 18 18" stroke="white" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="mb-2 fw-bold">{{ __('Welcome Back!') }}</h3>
                    <p class="mb-0 opacity-75">{{ __('Login to your account') }}</p>
                </div>

                <div class="card-body p-5">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Campo Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold text-dark fs-5">
                                {{ __('Email Address') }}
                            </label>
                            <div class="input-group" style="border-radius: 12px; overflow: hidden;">
                                <span class="input-group-text bg-light border-0 px-4">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="3" y="5" width="18" height="14" rx="2" stroke="#6c757d" stroke-width="2"/>
                                        <path d="M3 7L12 13L21 7" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                <input id="email" 
                                       type="email" 
                                       class="form-control border-0 bg-light ps-3 @error('email') is-invalid @enderror" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required 
                                       autocomplete="email" 
                                       autofocus
                                       style="padding: 16px; font-size: 16px;">
                                @error('email')
                                    <div class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Campo Password -->
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold text-dark fs-5">
                                {{ __('Password') }}
                            </label>
                            <div class="input-group" style="border-radius: 12px; overflow: hidden;">
                                <span class="input-group-text bg-light border-0 px-4">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="3" y="11" width="18" height="11" rx="2" stroke="#6c757d" stroke-width="2"/>
                                        <path d="M7 11V7C7 4.23858 9.23858 2 12 2C14.7614 2 17 4.23858 17 7V11" stroke="#6c757d" stroke-width="2"/>
                                    </svg>
                                </span>
                                <input id="password" 
                                       type="password" 
                                       class="form-control border-0 bg-light ps-3 @error('password') is-invalid @enderror" 
                                       name="password" 
                                       required 
                                       autocomplete="current-password"
                                       style="padding: 16px; font-size: 16px;">
                                @error('password')
                                    <div class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Remember Me y Forgot Password -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       name="remember" 
                                       id="remember" 
                                       {{ old('remember') ? 'checked' : '' }}
                                       style="border-radius: 4px; cursor: pointer; width: 18px; height: 18px;">
                                <label class="form-check-label" for="remember" style="cursor: pointer; font-size: 15px; margin-left: 4px;">
                                    {{ __('Remember Me') }}
                                </label>
                            </div>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" 
                                   class="text-decoration-none" 
                                   style="color: #667eea; font-weight: 600; font-size: 15px; transition: color 0.2s;" 
                                   onmouseover="this.style.color='#764ba2'" 
                                   onmouseout="this.style.color='#667eea'">
                                    {{ __('Forgot Password?') }}
                                </a>
                            @endif
                        </div>

                        <!-- Botón Login -->
                        <div class="d-grid mb-4">
                            <button type="submit" 
                                    class="btn btn-lg text-white fw-bold" 
                                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px; padding: 18px; font-size: 18px; transition: transform 0.2s, box-shadow 0.2s;" 
                                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(102, 126, 234, 0.4)';" 
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                {{ __('Login') }}
                            </button>
                        </div>

                        <!-- Divider -->
                        @if (Route::has('register'))
                        <div class="text-center">
                            <hr class="my-4" style="opacity: 0.1;">
                            <p class="text-muted mb-0" style="font-size: 15px;">
                                {{ __("Don't have an account?") }}
                                <a href="{{ route('register') }}" 
                                   class="text-decoration-none fw-bold" 
                                   style="color: #667eea; transition: color 0.2s;" 
                                   onmouseover="this.style.color='#764ba2'" 
                                   onmouseout="this.style.color='#667eea'">
                                    {{ __('Sign Up') }}
                                </a>
                            </p>
                        </div>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-4">
                <small class="text-white opacity-75">© 2024 - Todos los derechos reservados</small>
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
    
    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }
    
    .form-check-input:focus {
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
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