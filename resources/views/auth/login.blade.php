@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="card" style="max-width:400px;margin:0 auto;">
    <h1> Acceso al Sistema</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Correo Electrónico</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label>Contraseña</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn btn-primary" style="width:100%">Entrar</button>
    </form>
    <p style="margin-top:16px;font-size:.85rem;color:#888;text-align:center;">
        ¿Necesitas rastrear un pedido?
        <a href="{{ route('home') }}">Búsqueda pública</a>
    </p>
</div>
@endsection
