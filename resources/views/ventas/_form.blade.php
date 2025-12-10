<form action="{{ $route }}" method="POST">
    @csrf
    @method($method)

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Cliente</label>
            <select name="cliente_id" class="form-select" required>
                <option value="">-- Seleccione el cliente --</option>

                @foreach ($clientes as $cli)
                    <option value="{{ $cli->id }}">
                        {{ $cli->nombre }} {{ $cli->apellido }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Producto</label>
            <select name="producto_id" id="producto" class="form-select" required>
                <option value="">-- Seleccione el producto --</option>

                @foreach ($productos as $prod)
                    <option value="{{ $prod->id }}" data-precio="{{ $prod->precio_venta }}">
                        {{ $prod->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row">

        <div class="col-md-4 mb-3">
            <label class="form-label">Cantidad</label>
            <input type="number" id="cantidad" name="cantidad" min="1" class="form-control" required>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Precio Unidad</label>
            <input type="text" id="precio" class="form-control" readonly>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Total</label>
            <input type="text" id="total" name="total" class="form-control" readonly>
        </div>

    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('ventas.index') }}" class="btn btn-secondary">Volver</a>
        <button class="btn btn-success">Guardar Venta</button>
    </div>

</form>


{{-- Script para calcular total --}}
<script>
    const producto = document.querySelector('#producto');
    const cantidad = document.querySelector('#cantidad');
    const precio = document.querySelector('#precio');
    const total = document.querySelector('#total');

    producto.addEventListener('change', calcular);
    cantidad.addEventListener('input', calcular);

    function calcular() {
        const precioUnit = parseFloat(producto.selectedOptions[0]?.dataset?.precio || 0);
        const cant = parseInt(cantidad.value || 0);

        precio.value = precioUnit;
        total.value = precioUnit * cant;
    }
</script>
