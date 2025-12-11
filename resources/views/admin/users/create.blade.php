@extends('layouts.app')

@section('content')

<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Crear Usuario</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf   

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input name="password" type="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Rol</label>
                <select name="role" class="form-control" required>
                    <option value="user">Usuario</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>

            <button class="btn btn-success">Guardar Usuario</button>
        </form>

    </div>
</div>

@endsection
