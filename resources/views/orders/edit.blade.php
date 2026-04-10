@extends('layouts.app')

@section('title', 'Editar Orden')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h1> Editar Orden: {{ $order->invoice_number }}</h1>
    <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary">← Volver</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('orders.update', $order) }}">
        @csrf @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label>Número de Factura *</label>
                <input type="text" name="invoice_number"
                       value="{{ old('invoice_number', $order->invoice_number) }}" required>
            </div>
            <div class="form-group">
                <label>Fecha y Hora de Orden *</label>
                <input type="datetime-local" name="order_datetime"
                       value="{{ old('order_datetime', $order->order_datetime->format('Y-m-d\TH:i')) }}" required>
            </div>
        </div>

        <label>Cliente *</label>
        <select name="customer_id" required>
            @foreach($customers as $c)
                <option value="{{ $c->id }}"
                    @selected(old('customer_id', $order->customer_id) == $c->id)>
                    {{ $c->customer_number }} – {{ $c->name_or_company }}
                </option>
            @endforeach
        </select>

        <label>Dirección de Entrega *</label>
        <textarea name="delivery_address" required>{{ old('delivery_address', $order->delivery_address) }}</textarea>

        <label>Notas</label>
        <textarea name="notes">{{ old('notes', $order->notes) }}</textarea>

        <button type="submit" class="btn btn-primary">Actualizar Orden</button>
    </form>
</div>
@endsection
