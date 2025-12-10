<form action="{{ $route }}" method="POST">
    @csrf
    @method($method)

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" 
               name="nombre" 
               class="form-control"
               value="{{ old('nombre', $proveedor->nombre ?? '') }}" 
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" 
               name="telefono" 
               class="form-control"
               value="{{ old('telefono', $proveedor->telefono ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" 
               name="email" 
               class="form-control"
               value="{{ old('email', $proveedor->email ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Dirección</label>
        <input type="text" 
               name="direccion" 
               class="form-control"
               value="{{ old('direccion', $proveedor->direccion ?? '') }}">
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
        <button class="btn btn-success">Guardar</button>
    </div>
</form>
