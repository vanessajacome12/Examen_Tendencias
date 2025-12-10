<form action="{{ $route }}" method="POST">
    @csrf
    @method($method)

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control"
            value="{{ $producto->nombre ?? old('nombre') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control">{{ $producto->descripcion ?? old('descripcion') }}</textarea>
    </div>

    <div class="row mb-3">
        <div class="col">
            <label>Precio Compra</label>
            <input type="number" step="0.01" name="precio_compra"
                   class="form-control"
                   value="{{ $producto->precio_compra ?? old('precio_compra') }}" required>
        </div>

        <div class="col">
            <label>Precio Venta</label>
            <input type="number" step="0.01" name="precio_venta"
                   class="form-control"
                   value="{{ $producto->precio_venta ?? old('precio_venta') }}" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" class="form-control"
               value="{{ $producto->stock ?? old('stock') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Proveedor</label>
        <select name="proveedor_id" class="form-control">
            <option value="">-- Sin proveedor --</option>
            @foreach($proveedores as $prov)
                <option value="{{ $prov->id }}"
                    {{ (isset($producto) && $producto->proveedor_id == $prov->id) ? 'selected' : '' }}>
                    {{ $prov->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
        <button class="btn btn-success">Guardar</button>
    </div>
</form>
