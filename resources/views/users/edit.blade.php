@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h1> Editar Usuario: {{ $user->name }}</h1>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">← Volver</a>
</div>

<div class="card" style="max-width:560px;">
    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf @method('PUT')

        <label>Nombre Completo *</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required>

        <label>Correo Electrónico *</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>

        <label>Rol / Departamento *</label>
        <select name="role_id" required>
            @foreach($roles as $role)
                <option value="{{ $role->id }}"
                    @selected(old('role_id', $user->role_id) == $role->id)>
                    {{ $role->name }}
                </option>
            @endforeach
        </select>

        <label>Estado</label>
        <select name="is_active" required>
            <option value="1" @selected(old('is_active', $user->is_active) == 1)>Activo</option>
            <option value="0" @selected(old('is_active', $user->is_active) == 0)>Inactivo</option>
        </select>

        <label>Nueva Contraseña <span style="font-weight:normal;color:#888">(dejar vacío para no cambiar)</span></label>
        <input type="password" name="password">

        <label>Confirmar Nueva Contraseña</label>
        <input type="password" name="password_confirmation">

        <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
    </form>
</div>
@endsection
