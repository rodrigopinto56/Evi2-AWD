@extends('layouts.app')

@section('title', 'Estado del Pedido')

@section('content')
<div class="card" style="max-width:700px;margin:0 auto;">
    <h1>Estado del Pedido</h1>

    <table style="margin-bottom:20px;">
        <tr><th style="width:200px">Factura</th><td>{{ $order->invoice_number }}</td></tr>
        <tr><th>Cliente</th><td>{{ $customer->name_or_company }}</td></tr>
        <tr><th>Fecha de Orden</th><td>{{ $order->order_datetime->format('d/m/Y H:i') }}</td></tr>
        <tr><th>Dirección de Entrega</th><td>{{ $order->delivery_address }}</td></tr>
        <tr>
            <th>Estado Actual</th>
            <td>
                @php
                    $statusClass = strtolower($order->status);
                    $statusLabels = [
                        'ORDERED'    => 'Pedido Recibido',
                        'IN_PROCESS' => 'En Proceso',
                        'IN_ROUTE'   => 'En Ruta',
                        'DELIVERED'  => 'Entregado',
                        'CANCELED'   => 'Cancelado',
                    ];
                @endphp
                <span class="badge badge-{{ $statusClass }}">
                    {{ $statusLabels[$order->status] ?? $order->status }}
                </span>
            </td>
        </tr>
    </table>

    {{-- Show status history with dates --}}
    @if($order->statusHistories->count())
        <h2>Historial de Movimientos</h2>
        <table style="margin-bottom:20px;">
            <thead>
                <tr><th>Fecha</th><th>Estado Anterior</th><th>Estado Nuevo</th></tr>
            </thead>
            <tbody>
                @foreach($order->statusHistories as $h)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($h->changed_at)->format('d/m/Y H:i') }}</td>
                    <td><span class="badge badge-{{ strtolower($h->old_status) }}">{{ $h->old_status }}</span></td>
                    <td><span class="badge badge-{{ strtolower($h->new_status) }}">{{ $h->new_status }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- If delivered: show delivery photo --}}
    @if($order->isDelivered())
        @php $deliveryPhotos = $order->evidencesOfType('DELIVERY_EVIDENCE'); @endphp
        @if($deliveryPhotos->count())
            <h2>📷 Evidencia de Entrega</h2>
            <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
                @foreach($deliveryPhotos as $ev)
                    <div>
                        <img src="{{ asset('storage/' . $ev->photo_url) }}"
                             alt="Evidencia de entrega"
                             style="max-width:280px;border-radius:6px;border:1px solid #ddd;">
                        <p style="font-size:.8rem;color:#666;margin-top:4px;">
                            {{ \Carbon\Carbon::parse($ev->uploaded_at)->format('d/m/Y H:i') }}
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <p style="color:#888;margin-bottom:16px;"><em>Aún no hay foto de entrega disponible.</em></p>
        @endif
    @endif

    {{-- If in process: show current step and date --}}
    @if($order->status === 'IN_PROCESS')
        <div style="background:#fff3e0;border:1px solid #ffe082;border-radius:6px;padding:14px;margin-bottom:16px;">
             <strong>Tu pedido está siendo preparado en almacén.</strong><br>
            @if($order->statusHistories->last())
                Desde: {{ \Carbon\Carbon::parse($order->statusHistories->last()->changed_at)->format('d/m/Y H:i') }}
            @endif
        </div>
    @endif

    <a href="{{ route('home') }}" class="btn btn-secondary">← Nueva Búsqueda</a>
</div>
@endsection
