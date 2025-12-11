<div class="card border-0 shadow-lg" style="border-radius: 20px; animation: fadeInUp 0.6s ease-out;">
    <div class="card-body p-4 p-md-5">

        <h2 class="fw-bold mb-4" style="color: #4a548c; border-bottom: 2px solid #e9ecef; padding-bottom: 10px;">
            Registrar Nueva Venta
        </h2>
        <p class="text-muted mb-5">
            Seleccione el cliente, el producto y la cantidad para calcular el total.
        </p>

        <form action="{{ $route }}" method="POST">
            @csrf
            @method($method)

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark">
                        <span class="text-danger">*</span> Cliente
                    </label>
                    <div class="input-group custom-input-group">
                        <span class="input-group-text bg-light border-0 px-3">
                            {{-- Icono de Usuario/Cliente --}}
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="8" r="4" stroke="#6c757d" stroke-width="2"/>
                                <path d="M6 21C6 17.134 8.686 14 12 14C15.314 14 18 17.134 18 21" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <select name="cliente_id" class="form-select border-0 bg-light ps-2 custom-form-control-select" required>
                            <option value="">-- Seleccione el cliente --</option>
                            @foreach ($clientes as $cli)
                                <option value="{{ $cli->id }}"
                                    {{ (isset($venta) && $venta->cliente_id == $cli->id) ? 'selected' : '' }}>
                                    {{ $cli->nombre }} {{ $cli->apellido }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark">
                        <span class="text-danger">*</span> Producto
                    </label>
                    <div class="input-group custom-input-group">
                        <span class="input-group-text bg-light border-0 px-3">
                            {{-- Icono de Producto/Articulo --}}
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 8V19C3 20.1046 3.89543 21 5 21H19C20.1046 21 21 20.1046 21 19V8" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3 8H21" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                                <path d="M8 5L12 2L16 5" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <select name="producto_id" id="producto" class="form-select border-0 bg-light ps-2 custom-form-control-select" required>
                            <option value="">-- Seleccione el producto --</option>
                            @foreach ($productos as $prod)
                                <option value="{{ $prod->id }}" data-precio="{{ $prod->precio_venta }}"
                                    {{ (isset($venta) && $venta->producto_id == $prod->id) ? 'selected' : '' }}>
                                    {{ $prod->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-dark">
                        <span class="text-danger">*</span> Cantidad
                    </label>
                    <div class="input-group custom-input-group">
                        <span class="input-group-text bg-light border-0 px-3">
                            {{-- Icono de Número --}}
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 19H20" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                                <path d="M4 12H20" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                                <path d="M4 5H20" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <input type="number" id="cantidad" name="cantidad" min="1" 
                            class="form-control border-0 bg-light ps-2 custom-form-control" 
                            value="{{ $venta->cantidad ?? old('cantidad') }}"
                            placeholder="Mínimo 1" required
                            style="padding: 12px; font-size: 15px;">
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-dark">
                        Precio Unidad
                    </label>
                    <div class="input-group custom-input-group">
                        <span class="input-group-text bg-light border-0 px-3">
                            {{-- Icono de Dólar --}}
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="#6c757d" stroke-width="2"/>
                                <path d="M12 6V18" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                                <path d="M10 8H14" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                                <path d="M10 16H14" stroke="#6c757d" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <input type="text" id="precio" 
                            class="form-control border-0 bg-light ps-2 custom-form-control bg-white text-muted" 
                            readonly 
                            value="{{ isset($venta) ? $venta->precio_unidad : '' }}"
                            style="padding: 12px; font-size: 15px;">
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-dark">
                        Total
                    </label>
                    <div class="input-group custom-input-group">
                        <span class="input-group-text bg-light border-0 px-3">
                            {{-- Icono de Total/Check --}}
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17 10H7M17 14H7M2 19V5C2 3.89543 2.89543 3 4 3H20C21.1046 3 22 3.89543 22 5V19C22 20.1046 21.1046 21 20 21H4C2.89543 21 2 20.1046 2 19Z" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <input type="text" id="total" name="total" 
                            class="form-control border-0 bg-light ps-2 custom-form-control bg-white fw-bold" 
                            readonly 
                            value="{{ isset($venta) ? $venta->total : '' }}"
                            style="padding: 12px; font-size: 15px;">
                    </div>
                </div>
            </div>

            <hr class="my-5">

            <div class="d-flex justify-content-between gap-3 pt-3">
                <a href="{{ route('ventas.index') }}" 
                    class="btn btn-secondary btn-lg flex-fill custom-btn-cancel" 
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0,0,0,0.15)';" 
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle; margin-right: 6px;">
                        <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Volver
                </a>
                <button type="submit" 
                        class="btn btn-lg text-white flex-fill custom-btn-submit" 
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(102, 126, 234, 0.4)';" 
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle; margin-right: 6px;">
                        <path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Guardar Venta
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const producto = document.querySelector('#producto');
        const cantidad = document.querySelector('#cantidad');
        const precio = document.querySelector('#precio');
        const total = document.querySelector('#total');

        // Función de cálculo
        function calcular() {
            // Aseguramos que la opción seleccionada exista
            const selectedOption = producto.selectedOptions[0];
            const precioUnit = parseFloat(selectedOption?.dataset?.precio || 0);
            const cant = parseInt(cantidad.value || 0);

            // Formatear precios a dos decimales
            const formattedPrice = precioUnit.toFixed(2);
            const calculatedTotal = (precioUnit * cant).toFixed(2);

            precio.value = formattedPrice;
            total.value = calculatedTotal;
        }

        producto.addEventListener('change', calcular);
        cantidad.addEventListener('input', calcular);

        // Inicializar el cálculo al cargar la página si ya hay valores
        if (producto.value && cantidad.value) {
            calcular();
        }
    });
</script>


<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .custom-input-group {
        border-radius: 12px; 
        overflow: hidden;
    }

    /* Estilo del Formulario de Control (Input) */
    .custom-form-control {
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
    
    .custom-form-control:focus, .custom-form-control-select:focus {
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
    
    /* Estilo para inputs de solo lectura para que se vean diferentes */
    input[readonly] {
        background-color: #fff !important; 
        cursor: default;
    }
</style>