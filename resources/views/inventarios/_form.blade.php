<form action="{{ $route }}" method="POST">
    @csrf
    @method($method)

    {{-- Selección de Producto --}}
    <div class="mb-4">
        <label class="form-label fw-semibold text-dark">
            <span class="text-danger">*</span> Producto
        </label>
        <div class="input-group" style="border-radius: 12px; overflow: hidden;">
            <span class="input-group-text bg-light border-0 px-3">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="3" width="7" height="7" rx="1" stroke="#6c757d" stroke-width="2"/>
                    <rect x="14" y="3" width="7" height="7" rx="1" stroke="#6c757d" stroke-width="2"/>
                    <rect x="3" y="14" width="7" height="7" rx="1" stroke="#6c757d" stroke-width="2"/>
                    <rect x="14" y="14" width="7" height="7" rx="1" stroke="#6c757d" stroke-width="2"/>
                </svg>
            </span>
            <select name="producto_id" 
                    class="form-select border-0 bg-light ps-2 @error('producto_id') is-invalid @enderror" 
                    required
                    style="padding: 12px; font-size: 15px;">
                <option value="">-- Seleccione el producto --</option>
                @foreach ($productos as $p)
                    <option value="{{ $p->id }}">{{ $p->nombre }}</option>
                @endforeach
            </select>
            @error('producto_id')
                <div class="invalid-feedback">
                    <strong>{{ $message }}</strong>
                </div>
            @enderror
        </div>
    </div>

    {{-- Fila: Tipo, Cantidad, Fecha --}}
    <div class="row mb-4">
        
        {{-- Tipo de Movimiento --}}
        <div class="col-md-4 mb-3 mb-md-0">
            <label class="form-label fw-semibold text-dark">
                <span class="text-danger">*</span> Tipo de Movimiento
            </label>
            <div class="input-group" style="border-radius: 12px; overflow: hidden;">
                <span class="input-group-text bg-light border-0 px-3">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7 16L12 21L17 16" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M17 8L12 3L7 8" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="12" y1="21" x2="12" y2="3" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                <select name="tipo_movimiento" 
                        class="form-select border-0 bg-light ps-2 @error('tipo_movimiento') is-invalid @enderror" 
                        required
                        style="padding: 12px; font-size: 15px;">
                    <option value="entrada">Entrada</option>
                    <option value="salida">Salida</option>
                </select>
                @error('tipo_movimiento')
                    <div class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </div>
                @enderror
            </div>
        </div>

        {{-- Cantidad --}}
        <div class="col-md-4 mb-3 mb-md-0">
            <label class="form-label fw-semibold text-dark">
                <span class="text-danger">*</span> Cantidad
            </label>
            <div class="input-group" style="border-radius: 12px; overflow: hidden;">
                <span class="input-group-text bg-light border-0 px-3">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7 4V20" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                        <path d="M4 7L7 4L10 7" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M17 20V4" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                        <path d="M14 17L17 20L20 17" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <input type="number" 
                       name="cantidad" 
                       class="form-control border-0 bg-light ps-2 @error('cantidad') is-invalid @enderror"
                       min="1" 
                       required
                       style="padding: 12px; font-size: 15px;">
                @error('cantidad')
                    <div class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </div>
                @enderror
            </div>
        </div>

        {{-- Fecha --}}
        <div class="col-md-4">
            <label class="form-label fw-semibold text-dark">
                <span class="text-danger">*</span> Fecha
            </label>
            <div class="input-group" style="border-radius: 12px; overflow: hidden;">
                <span class="input-group-text bg-light border-0 px-3">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="3" y="4" width="18" height="18" rx="2" stroke="#6c757d" stroke-width="2"/>
                        <line x1="3" y1="9" x2="21" y2="9" stroke="#6c757d" stroke-width="2"/>
                        <line x1="9" y1="2" x2="9" y2="6" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                        <line x1="15" y1="2" x2="15" y2="6" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                <input type="datetime-local" 
                       name="fecha" 
                       class="form-control border-0 bg-light ps-2 @error('fecha') is-invalid @enderror"
                       value="{{ now()->format('Y-m-d\TH:i') }}"
                       required
                       style="padding: 12px; font-size: 15px;">
                @error('fecha')
                    <div class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </div>
                @enderror
            </div>
        </div>

    </div>

    {{-- Descripción --}}
    <div class="mb-4">
        <label class="form-label fw-semibold text-dark">
            Descripción
        </label>
        <div class="input-group" style="border-radius: 12px; overflow: hidden;">
            <span class="input-group-text bg-light border-0 px-3" style="align-items: flex-start; padding-top: 16px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 7H20M4 12H20M4 17H12" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </span>
            <textarea name="descripcion" 
                      class="form-control border-0 bg-light ps-2 @error('descripcion') is-invalid @enderror"
                      rows="4"
                      style="padding: 12px; font-size: 15px;"></textarea>
            @error('descripcion')
                <div class="invalid-feedback">
                    <strong>{{ $message }}</strong>
                </div>
            @enderror
        </div>
    </div>

    {{-- Botones --}}
    <div class="d-flex justify-content-between gap-3 pt-3">
        <a href="{{ route('inventarios.index') }}" 
           class="btn btn-secondary btn-lg flex-fill" 
           style="border-radius: 12px; padding: 14px; font-weight: 600; transition: all 0.2s;"
           onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0,0,0,0.15)';" 
           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle; margin-right: 6px;">
                <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Volver
        </a>
        <button type="submit" 
                class="btn btn-lg text-white flex-fill" 
                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px; padding: 14px; font-weight: 600; transition: all 0.2s;"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(102, 126, 234, 0.4)';" 
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle; margin-right: 6px;">
                <path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Guardar Movimiento
        </button>
    </div>

</form>

<style>
    .form-control:focus,
    .form-select:focus {
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        background-color: #fff !important;
    }
    
    .input-group-text {
        background-color: #f8f9fa !important;
    }
    
    .btn:active {
        transform: scale(0.98) !important;
    }

    .form-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 16px 12px;
    }
</style>