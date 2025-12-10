<form action="{{ $route }}" method="POST">
    @csrf
    @method($method)

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control"
                   value="{{ $cliente->nombre ?? old('nombre') }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Apellido</label>
            <input type="text" name="apellido" class="form-control"
                   value="{{ $cliente->apellido ?? old('apellido') }}" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control"
               value="{{ $cliente->telefono ?? old('telefono') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
               value="{{ $cliente->email ?? old('email') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Dirección</label>
        <input type="text" name="direccion" class="form-control"
               value="{{ $cliente->direccion ?? old('direccion') }}">
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
        <button class="btn btn-success">Guardar</button>
    </div>
</form>
