@extends('layouts.app')

@section('title', 'Detalle Orden ' . $order->invoice_number)

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h1>Orden: {{ $order->invoice_number }}</h1>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">← Volver</a>
</div>

<div class="card">
    <h2>Información General</h2>
    <table>
        <tr><th style="width:200px">Factura</th><td>{{ $order->invoice_number }}</td></tr>
        <tr><th>Cliente</th><td>{{ $order->customer->name_or_company }} ({{ $order->customer->customer_number }})</td></tr>
        <tr><th>RFC</th><td>{{ $order->customer->rfc }}</td></tr>
        <tr><th>Fecha de Orden</th><td>{{ $order->order_datetime->format('d/m/Y H:i') }}</td></tr>
        <tr><th>Dirección de Entrega</th><td>{{ $order->delivery_address }}</td></tr>
        <tr><th>Notas</th><td>{{ $order->notes ?? '—' }}</td></tr>
        <tr><th>Creado por</th><td>{{ $order->createdBy->name ?? '—' }}</td></tr>
        <tr>
            <th>Estado</th>
            <td><span class="badge badge-{{ strtolower($order->status) }}">{{ $order->status }}</span></td>
        </tr>
    </table>

    @if(in_array(auth()->user()->role->name, ['Admin','Sales']))
        <div style="margin-top:16px;">
            <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning btn-sm"> Editar Orden</a>
        </div>
    @endif
</div>

{{-- ── Status Change ─────────────────────────────────────────────────────── --}}
@php
    $nextStatus = $order->nextStatus();
    $user = auth()->user();
    $canChangeStatus = $nextStatus && (
        ($nextStatus === 'IN_PROCESS' && ($user->isWarehouse() || $user->isAdmin())) ||
        ($nextStatus === 'IN_ROUTE'   && ($user->isWarehouse() || $user->isAdmin())) ||
        ($nextStatus === 'DELIVERED'  && ($user->isRoute()     || $user->isAdmin()))
    );
@endphp

@if($canChangeStatus)
<div class="card">
    <h2>Cambiar Estado</h2>
    <p style="color:#555;margin-bottom:12px;">
        Siguiente estado permitido:
        <span class="badge badge-{{ strtolower($nextStatus) }}">{{ $nextStatus }}</span>
    </p>
    <form method="POST" action="{{ route('orders.changeStatus', $order) }}">
        @csrf @method('PATCH')
        <input type="hidden" name="new_status" value="{{ $nextStatus }}">
        <button class="btn btn-primary" onclick="return confirm('¿Cambiar estado a {{ $nextStatus }}?')">
             Confirmar cambio a {{ $nextStatus }}
        </button>
    </form>
</div>
@endif

{{-- ── Evidence Upload (Route/Admin, only when IN_ROUTE or DELIVERED) ──────── --}}
@if(($user->isRoute() || $user->isAdmin()) && in_array($order->status, ['IN_ROUTE','DELIVERED']))
<div class="card">
    <h2> Subir Evidencia Fotográfica</h2>
    <form method="POST" action="{{ route('orders.uploadEvidence', $order) }}"
          enctype="multipart/form-data">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Tipo de Evidencia</label>
                <select name="type" required>
                    <option value="LOADED_UNIT">Unidad Cargada</option>
                    <option value="DELIVERY_EVIDENCE">Evidencia de Entrega</option>
                </select>
            </div>
            <div class="form-group">
                <label>Fotografía</label>
                <input type="file" name="photo" accept="image/*" required style="border:none;padding:0;">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Subir Foto</button>
    </form>
</div>
@endif

{{-- ── Evidence Gallery ─────────────────────────────────────────────────── --}}
@if($order->evidences->count())
<div class="card">
    <h2>Evidencias</h2>
    <div style="display:flex;gap:16px;flex-wrap:wrap;">
        @foreach($order->evidences as $ev)
        <div style="border:1px solid #ddd;border-radius:6px;padding:10px;max-width:260px;">
            <img src="{{ asset('storage/' . $ev->photo_url) }}"
                 alt="{{ $ev->type }}"
                 style="width:100%;border-radius:4px;margin-bottom:8px;">
            <p style="font-size:.8rem;font-weight:600;">{{ $ev->type }}</p>
            <p style="font-size:.75rem;color:#888;">
                {{ $ev->uploadedBy->name ?? '—' }} –
                {{ \Carbon\Carbon::parse($ev->uploaded_at)->format('d/m/Y H:i') }}
            </p>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- ── Status History ────────────────────────────────────────────────────── --}}
@if($order->statusHistories->count())
<div class="card">
    <h2>Historial de Estados</h2>
    <table>
        <thead><tr><th>Fecha</th><th>De</th><th>A</th><th>Por</th></tr></thead>
        <tbody>
            @foreach($order->statusHistories as $h)
            <tr>
                <td>{{ \Carbon\Carbon::parse($h->changed_at)->format('d/m/Y H:i') }}</td>
                <td><span class="badge badge-{{ strtolower($h->old_status) }}">{{ $h->old_status }}</span></td>
                <td><span class="badge badge-{{ strtolower($h->new_status) }}">{{ $h->new_status }}</span></td>
                <td>{{ $h->changedBy->name ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
