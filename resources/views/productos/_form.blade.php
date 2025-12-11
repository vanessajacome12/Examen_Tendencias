<div class="card border-0 shadow-lg" style="border-radius: 20px; animation: fadeInUp 0.6s ease-out;">
    <div class="card-body p-4 p-md-5">

        <h2 class="fw-bold mb-4" style="color: #4a548c; border-bottom: 2px solid #e9ecef; padding-bottom: 10px;">
            Datos del Producto
        </h2>
        <p class="text-muted mb-5">
            Ingresa la información detallada, precios y stock del artículo.
        </p>

        <form action="{{ $route }}" method="POST">
            @csrf
            @method($method)

            <div class="mb-4">
                <label for="nombre" class="form-label fw-semibold text-dark">
                    <span class="text-danger">*</span> Nombre del Producto
                </label>
                <div class="input-group custom-input-group">
                    <span class="input-group-text bg-light border-0 px-3">
                        {{-- Icono de Etiqueta/Tag --}}
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 2H17C18.1046 2 19 2.89543 19 4V7H5V4C5 2.89543 5.89543 2 7 2Z" fill="#6c757d" opacity="0.4"/>
                            <path d="M19 7H5V20C5 21.1046 5.89543 22 7 22H17C18.1046 22 19 21.1046 19 20V7Z" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" id="nombre" name="nombre" 
                        class="form-control border-0 bg-light ps-2 custom-form-control"
                        value="{{ $producto->nombre ?? old('nombre') }}" 
                        required
                        placeholder="Nombre completo del producto"
                        style="padding: 12px; font-size: 15px;">
                </div>
            </div>

            <div class="mb-4">
                <label for="descripcion" class="form-label fw-semibold text-dark">
                    Descripción
                </label>
                {{-- No usamos input-group para textarea --}}
                <textarea id="descripcion" name="descripcion" class="form-control bg-light custom-textarea" rows="3"
                    placeholder="Detalles, materiales y especificaciones del producto."
                    style="padding: 12px; font-size: 15px;">{{ $producto->descripcion ?? old('descripcion') }}</textarea>
            </div>
            
            <h3 class="fw-bold mt-4 mb-4" style="color: #4a548c; border-bottom: 2px solid #e9ecef; padding-bottom: 10px;">
                Precios y Stock
            </h3>

            <div class="row mb-4 g-4">
                <div class="col-md-6">
                    <label for="precio_compra" class="form-label fw-semibold text-dark">
                        Precio de Compra ($) <span class="text-danger">*</span>
                    </label>
                    <div class="input-group custom-input-group">
                        <span class="input-group-text bg-light border-0 px-3">
                            {{-- Icono de Moneda --}}
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="#6c757d" stroke-width="2"/>
                                <path d="M12 6V18" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                                <path d="M10 8H14" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                                <path d="M10 16H14" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <input type="number" step="0.01" id="precio_compra" name="precio_compra"
                            class="form-control border-0 bg-light ps-2 custom-form-control"
                            value="{{ $producto->precio_compra ?? old('precio_compra') }}" required
                            placeholder="0.00"
                            style="padding: 12px; font-size: 15px;">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="precio_venta" class="form-label fw-semibold text-dark">
                        Precio de Venta ($) <span class="text-danger">*</span>
                    </label>
                    <div class="input-group custom-input-group">
                        <span class="input-group-text bg-light border-0 px-3">
                            {{-- Icono de Moneda --}}
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="#6c757d" stroke-width="2"/>
                                <path d="M12 6V18" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                                <path d="M10 8H14" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                                <path d="M10 16H14" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <input type="number" step="0.01" id="precio_venta" name="precio_venta"
                            class="form-control border-0 bg-light ps-2 custom-form-control"
                            value="{{ $producto->precio_venta ?? old('precio_venta') }}" required
                            placeholder="0.00"
                            style="padding: 12px; font-size: 15px;">
                    </div>
                </div>
            </div>

            <div class="row mb-4 g-4">
                <div class="col-md-6">
                    <label for="stock" class="form-label fw-semibold text-dark">
                        Stock Inicial <span class="text-danger">*</span>
                    </label>
                    <div class="input-group custom-input-group">
                        <span class="input-group-text bg-light border-0 px-3">
                            {{-- Icono de Caja/Stock --}}
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 8V19C3 20.1046 3.89543 21 5 21H19C20.1046 21 21 20.1046 21 19V8" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3 8H21" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                                <path d="M8 5L12 2L16 5" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <input type="number" id="stock" name="stock" 
                            class="form-control border-0 bg-light ps-2 custom-form-control"
                            value="{{ $producto->stock ?? old('stock') }}" required 
                            placeholder="Cantidad de unidades"
                            style="padding: 12px; font-size: 15px;">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="proveedor_id" class="form-label fw-semibold text-dark">
                        Proveedor
                    </label>
                    <div class="input-group custom-input-group">
                        <span class="input-group-text bg-light border-0 px-3">
                            {{-- Icono de Camión/Entrega --}}
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 17H2V7C2 6.44772 2.44772 6 3 6H21C21.5523 6 22 6.44772 22 7V17Z" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="5" cy="19" r="2" stroke="#6c757d" stroke-width="2"/>
                                <circle cx="19" cy="19" r="2" stroke="#6c757d" stroke-width="2"/>
                            </svg>
                        </span>
                        {{-- Select debe ser estilizado con las clases de form-select --}}
                        <select id="proveedor_id" name="proveedor_id" class="form-select border-0 bg-light ps-2 custom-form-control-select">
                            <option value="">-- Seleccionar proveedor --</option>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->id }}"
                                    {{ (isset($producto) && $producto->proveedor_id == $prov->id) ? 'selected' : '' }}>
                                    {{ $prov->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            
            <hr class="my-5">

            <div class="d-flex justify-content-between gap-3 pt-3">
                <a href="{{ route('productos.index') }}" 
                    class="btn btn-secondary btn-lg flex-fill custom-btn-cancel" 
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0,0,0,0.15)';" 
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle; margin-right: 6px;">
                        <path d="M6 18L18 6M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    Cancelar
                </a>
                <button type="submit" 
                        class="btn btn-lg text-white flex-fill custom-btn-submit" 
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(102, 126, 234, 0.4)';" 
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle; margin-right: 6px;">
                        <path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Guardar Producto
                </button>
            </div>
        </form>

    </div>
</div>

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .custom-input-group {
        border-radius: 12px; 
        overflow: hidden;
    }

    /* Estilo del Formulario de Control (Input y Textarea) */
    .custom-form-control, .custom-textarea {
        padding: 12px;
        font-size: 15px;
        border: none !important;
        background-color: #f8f9fa !important;
    }

    /* Estilo para el SELECT, forzando un estilo similar al input */
    .custom-form-control-select {
        height: 48px; /* Ajuste manual para que coincida con la altura de los inputs */
        padding: 12px 20px 12px 10px;
        border: none !important;
        background-color: #f8f9fa !important;
    }
    
    .custom-form-control:focus, .custom-textarea:focus, .custom-form-control-select:focus {
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25) !important;
        background-color: #fff !important;
    }
    
    .input-group-text {
        background-color: #f8f9fa !important;
        border-right: none !important;
    }
    
    /* Estilos de Botón Guardar (Gradiente Azul/Morado) */
    .custom-btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
        border: none; 
        border-radius: 12px; 
        padding: 14px; 
        font-weight: 600; 
        transition: all 0.2s;
    }

    .custom-btn-cancel {
        border-radius: 12px; 
        padding: 14px; 
        font-weight: 600; 
        transition: all 0.2s;
    }
    
    .btn:active {
        transform: scale(0.98) !important;
    }
</style>