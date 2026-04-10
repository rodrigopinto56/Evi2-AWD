@extends('layouts.app')

@section('title', 'Rastreo de Pedido')

@section('content')
<div class="card" style="max-width:500px;margin:0 auto;">
    <h1> Rastrear mi Pedido</h1>
    <p style="margin-bottom:20px;color:#555;">
        Ingresa tu número de cliente y número de factura para consultar el estado de tu pedido.
    </p>
    <form method="POST" action="{{ route('track') }}">
        @csrf
        <label>Número de Cliente</label>
        <input type="text" name="customer_number" value="{{ old('customer_number') }}"
               placeholder="Ej. CUST-001" required>

        <label>Número de Factura</label>
        <input type="text" name="invoice_number" value="{{ old('invoice_number') }}"
               placeholder="Ej. FAC-2024-001" required>

        <button type="submit" class="btn btn-primary" style="width:100%">Consultar</button>
    </form>
</div>
@endsection
