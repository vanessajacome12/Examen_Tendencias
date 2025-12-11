<form action="{{ $route }}" method="POST">
    @csrf
    @method($method)

    <div class="row mb-4">
        <div class="col-md-6 mb-3 mb-md-0">
            <label class="form-label fw-semibold text-dark">
                <span class="text-danger">*</span> Nombre
            </label>
            <div class="input-group" style="border-radius: 12px; overflow: hidden;">
                <span class="input-group-text bg-light border-0 px-3">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="8" r="4" stroke="#6c757d" stroke-width="2"/>
                        <path d="M6 21C6 17.134 8.686 14 12 14C15.314 14 18 17.134 18 21" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                <input type="text" 
                       name="nombre" 
                       class="form-control border-0 bg-light ps-2 @error('nombre') is-invalid @enderror"
                       value="{{ $cliente->nombre ?? old('nombre') }}" 
                       required
                       style="padding: 12px; font-size: 15px;">
                @error('nombre')
                    <div class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </div>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold text-dark">
                <span class="text-danger">*</span> Apellido
            </label>
            <div class="input-group" style="border-radius: 12px; overflow: hidden;">
                <span class="input-group-text bg-light border-0 px-3">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="8" r="4" stroke="#6c757d" stroke-width="2"/>
                        <path d="M6 21C6 17.134 8.686 14 12 14C15.314 14 18 17.134 18 21" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                <input type="text" 
                       name="apellido" 
                       class="form-control border-0 bg-light ps-2 @error('apellido') is-invalid @enderror"
                       value="{{ $cliente->apellido ?? old('apellido') }}" 
                       required
                       style="padding: 12px; font-size: 15px;">
                @error('apellido')
                    <div class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </div>
                @enderror
            </div>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold text-dark">
            Teléfono
        </label>
        <div class="input-group" style="border-radius: 12px; overflow: hidden;">
            <span class="input-group-text bg-light border-0 px-3">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 16.92V19.92C22 20.4728 21.5523 20.9203 21 20.9203H18C8.05887 20.9203 0 12.8614 0 2.92029C0 2.36801 0.447715 1.92029 1 1.92029H4C4.55228 1.92029 5 2.36801 5 2.92029V5.92029C5 6.47258 4.55228 6.92029 4 6.92029H3C3 15.7559 10.1634 22.9203 19 22.9203V21.9203C19 21.368 19.4477 20.9203 20 20.9203H21C21.5523 20.9203 22 21.368 22 21.9203V16.92Z" fill="#6c757d"/>
                    <path d="M15.05 5C15.05 4.72386 15.2739 4.5 15.55 4.5H20.05C20.3261 4.5 20.55 4.72386 20.55 5V9.5C20.55 9.77614 20.3261 10 20.05 10C19.7739 10 19.55 9.77614 19.55 9.5V6.20711L15.3284 10.4289C15.1331 10.6242 14.8169 10.6242 14.6216 10.4289C14.4263 10.2337 14.4263 9.91709 14.6216 9.72183L18.8431 5.5H15.55C15.2739 5.5 15.05 5.27614 15.05 5Z" fill="#6c757d"/>
                </svg>
            </span>
            <input type="text" 
                   name="telefono" 
                   class="form-control border-0 bg-light ps-2 @error('telefono') is-invalid @enderror"
                   value="{{ $cliente->telefono ?? old('telefono') }}"
                   style="padding: 12px; font-size: 15px;">
            @error('telefono')
                <div class="invalid-feedback">
                    <strong>{{ $message }}</strong>
                </div>
            @enderror
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold text-dark">
            Email
        </label>
        <div class="input-group" style="border-radius: 12px; overflow: hidden;">
            <span class="input-group-text bg-light border-0 px-3">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="5" width="18" height="14" rx="2" stroke="#6c757d" stroke-width="2"/>
                    <path d="M3 7L12 13L21 7" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </span>
            <input type="email" 
                   name="email" 
                   class="form-control border-0 bg-light ps-2 @error('email') is-invalid @enderror"
                   value="{{ $cliente->email ?? old('email') }}"
                   style="padding: 12px; font-size: 15px;">
            @error('email')
                <div class="invalid-feedback">
                    <strong>{{ $message }}</strong>
                </div>
            @enderror
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold text-dark">
            Dirección
        </label>
        <div class="input-group" style="border-radius: 12px; overflow: hidden;">
            <span class="input-group-text bg-light border-0 px-3">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C8.13 2 5 5.13 5 9C5 14.25 12 22 12 22C12 22 19 14.25 19 9C19 5.13 15.87 2 12 2Z" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="12" cy="9" r="2.5" stroke="#6c757d" stroke-width="2"/>
                </svg>
            </span>
            <input type="text" 
                   name="direccion" 
                   class="form-control border-0 bg-light ps-2 @error('direccion') is-invalid @enderror"
                   value="{{ $cliente->direccion ?? old('direccion') }}"
                   style="padding: 12px; font-size: 15px;">
            @error('direccion')
                <div class="invalid-feedback">
                    <strong>{{ $message }}</strong>
                </div>
            @enderror
        </div>
    </div>

    <div class="d-flex justify-content-between gap-3 pt-3">
        <a href="{{ route('clientes.index') }}" 
           class="btn btn-secondary btn-lg flex-fill" 
           style="border-radius: 12px; padding: 14px; font-weight: 600; transition: all 0.2s;"
           onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0,0,0,0.15)';" 
           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle; margin-right: 6px;">
                <path d="M6 18L18 6M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            Cancelar
        </a>
        <button type="submit" 
                class="btn btn-lg text-white flex-fill" 
                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px; padding: 14px; font-weight: 600; transition: all 0.2s;"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(102, 126, 234, 0.4)';" 
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle; margin-right: 6px;">
                <path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Guardar
        </button>
    </div>
</form>

<style>
    .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        background-color: #fff !important;
    }
    
    .input-group-text {
        background-color: #f8f9fa !important;
    }
    
    .btn:active {
        transform: scale(0.98) !important;
    }
</style>