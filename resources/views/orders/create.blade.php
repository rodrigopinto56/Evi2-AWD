@extends('layouts.app')

@section('title', 'Nueva Orden')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h1> Nueva Orden</h1>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">← Volver</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('orders.store') }}">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Número de Factura *</label>
                <input type="text" name="invoice_number" value="{{ old('invoice_number') }}"
                       placeholder="FAC-2024-005" required>
            </div>
            <div class="form-group">
                <label>Fecha y Hora de Orden *</label>
                <input type="datetime-local" name="order_datetime"
                       value="{{ old('order_datetime', now()->format('Y-m-d\TH:i')) }}" required>
            </div>
        </div>

        <label>Cliente *</label>
        <select name="customer_id" required>
            <option value="">— Seleccionar cliente —</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>
                    {{ $c->customer_number }} – {{ $c->name_or_company }}
                </option>
            @endforeach
        </select>

        <label>Dirección de Entrega *</label>
        <textarea name="delivery_address" required>{{ old('delivery_address') }}</textarea>

        <label>Notas</label>
        <textarea name="notes">{{ old('notes') }}</textarea>

        <button type="submit" class="btn btn-primary">Guardar Orden</button>
    </form>
</div>
@endsection
