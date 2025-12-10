<form action="{{ $route }}" method="POST">
    @csrf
    @method($method)

    <div class="mb-3">
        <label class="form-label">Producto</label>
        <select name="producto_id" class="form-select" required>
            <option value="">-- Seleccione el producto --</option>

            @foreach ($productos as $p)
                <option value="{{ $p->id }}">{{ $p->nombre }}</option>
            @endforeach

        </select>
    </div>

    <div class="row">

        <div class="col-md-4 mb-3">
            <label class="form-label">Tipo de Movimiento</label>
            <select name="tipo_movimiento" class="form-select" required>
                <option value="entrada">Entrada</option>
                <option value="salida">Salida</option>
            </select>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Cantidad</label>
            <input type="number" name="cantidad" class="form-control" min="1" required>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Fecha</label>
            <input type="datetime-local" name="fecha" class="form-control"
                value="{{ now()->format('Y-m-d\TH:i') }}">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción (opcional)</label>
        <textarea name="descripcion" class="form-control"></textarea>
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('inventarios.index') }}" class="btn btn-secondary">Volver</a>
        <button class="btn btn-success">Guardar Movimiento</button>
    </div>

</form>
