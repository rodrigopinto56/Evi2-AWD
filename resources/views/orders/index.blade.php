@extends('layouts.app')

@section('title', 'Órdenes')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h1>Órdenes</h1>
    @if(in_array(auth()->user()->role->name, ['Admin','Sales']))
        <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Nueva Orden</a>
    @endif
</div>

{{-- Search / filter bar --}}
<div class="card" style="padding:16px;">
    <form method="GET" action="{{ route('orders.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
        <div class="form-group" style="flex:2;min-width:200px;">
            <label>Buscar (factura o cliente)</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="FAC-2024-001...">
        </div>
        <div class="form-group" style="flex:1;min-width:160px;">
            <label>Estado</label>
            <select name="status">
                <option value="">Todos</option>
                @foreach(['ORDERED','IN_PROCESS','IN_ROUTE','DELIVERED','CANCELED'] as $s)
                    <option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-secondary"> Filtrar</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">✕ Limpiar</a>
        </div>
    </form>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    <table>
        <thead>
            <tr>
                <th>Factura</th>
                <th>Cliente</th>
                <th>Fecha Orden</th>
                <th>Estado</th>
                <th>Creado por</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>{{ $order->invoice_number }}</td>
                <td>{{ $order->customer->name_or_company }}</td>
                <td>{{ $order->order_datetime->format('d/m/Y') }}</td>
                <td>
                    <span class="badge badge-{{ strtolower($order->status) }}">{{ $order->status }}</span>
                </td>
                <td>{{ $order->createdBy->name ?? '—' }}</td>
                <td>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-info btn-sm">Ver</a>

                    @if(in_array(auth()->user()->role->name, ['Admin','Sales']))
                        <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning btn-sm">Editar</a>
                    @endif

                    @if(auth()->user()->isAdmin())
                        <form class="inline" method="POST" action="{{ route('orders.destroy', $order) }}"
                              onsubmit="return confirm('¿Archivar esta orden?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Archivar</button>
                        </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#888;padding:24px;">No hay órdenes.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:12px;">{{ $orders->links() }}</div>
@endsection
