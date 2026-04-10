@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1>Dashboard  Bienvenido, {{ auth()->user()->name }}</h1>

{{-- Stats --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="number" style="color:#1565c0">{{ $stats['ordered'] }}</div>
        <div class="label"> Nuevas</div>
    </div>
    <div class="stat-card">
        <div class="number" style="color:#e65100">{{ $stats['in_process'] }}</div>
        <div class="label"> En Proceso</div>
    </div>
    <div class="stat-card">
        <div class="number" style="color:#6a1b9a">{{ $stats['in_route'] }}</div>
        <div class="label"> En Ruta</div>
    </div>
    <div class="stat-card">
        <div class="number" style="color:#2e7d32">{{ $stats['delivered'] }}</div>
        <div class="label"> Entregadas</div>
    </div>
</div>

{{-- Quick links per role --}}
<div class="card">
    <h2>Acciones Rápidas</h2>
    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:8px;">
        <a href="{{ route('orders.index') }}" class="btn btn-primary"> Ver Órdenes</a>

        @if(in_array(auth()->user()->role->name, ['Admin','Sales']))
            <a href="{{ route('orders.create') }}" class="btn btn-secondary"> Nueva Orden</a>
        @endif

        @if(auth()->user()->isAdmin())
            <a href="{{ route('users.index') }}" class="btn btn-info"> Gestionar Usuarios</a>
            <a href="{{ route('orders.archived') }}" class="btn btn-warning"> Órdenes Archivadas</a>
        @endif
    </div>
</div>

{{-- Role description --}}
<div class="card">
    <h2>Tu Rol: {{ auth()->user()->role->name }}</h2>
    @php
        $roleDesc = [
            'Admin'      => 'Acceso completo: gestión de usuarios, órdenes, restauración y configuración.',
            'Sales'      => 'Puedes crear y editar órdenes para los clientes.',
            'Purchasing' => 'Consultas de órdenes e inventario para gestión de compras.',
            'Warehouse'  => 'Puedes cambiar el estado de ORDERED → IN_PROCESS → IN_ROUTE.',
            'Route'      => 'Puedes cambiar el estado a DELIVERED y subir fotografías de evidencia.',
        ];
    @endphp
    <p style="color:#555;">{{ $roleDesc[auth()->user()->role->name] ?? '' }}</p>
</div>
@endsection
