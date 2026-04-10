@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h1> Gestión de Usuarios</h1>
    <a href="{{ route('users.create') }}" class="btn btn-primary">+ Nuevo Usuario</a>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol / Departamento</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role->name ?? '—' }}</td>
                <td>
                    @if($user->is_active)
                        <span class="badge badge-active">Activo</span>
                    @else
                        <span class="badge badge-inactive">Inactivo</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">Editar</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:#888;padding:24px;">Sin usuarios.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
