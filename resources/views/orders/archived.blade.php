@extends('layouts.app')

@section('title', 'Órdenes Archivadas')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h1> Órdenes Archivadas</h1>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">← Volver a Órdenes</a>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    <table>
        <thead>
            <tr>
                <th>Factura</th>
                <th>Cliente</th>
                <th>Estado al archivar</th>
                <th>Archivada el</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>{{ $order->invoice_number }}</td>
                <td>{{ $order->customer->name_or_company }}</td>
                <td><span class="badge badge-{{ strtolower($order->status) }}">{{ $order->status }}</span></td>
                <td>{{ $order->deleted_at->format('d/m/Y H:i') }}</td>
                <td>
                    <form class="inline" method="POST"
                          action="{{ route('orders.restore', $order->id) }}"
                          onsubmit="return confirm('¿Restaurar esta orden?')">
                        @csrf @method('PATCH')
                        <button class="btn btn-primary btn-sm">♻️ Restaurar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;color:#888;padding:24px;">
                    No hay órdenes archivadas.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:12px;">{{ $orders->links() }}</div>
@endsection
