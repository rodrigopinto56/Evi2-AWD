@extends('layouts.app')

@section('title', 'Nuevo Usuario')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h1> Nuevo Usuario</h1>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">← Volver</a>
</div>

<div class="card" style="max-width:560px;">
    <form method="POST" action="{{ route('users.store') }}">
        @csrf

        <label>Nombre Completo *</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Correo Electrónico *</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Rol / Departamento *</label>
        <select name="role_id" required>
            <option value="">— Seleccionar —</option>
            @foreach($roles as $role)
                <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>
                    {{ $role->name }}
                </option>
            @endforeach
        </select>

        <label>Contraseña *</label>
        <input type="password" name="password" required>

        <label>Confirmar Contraseña *</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit" class="btn btn-primary">Crear Usuario</button>
    </form>
</div>
@endsection
