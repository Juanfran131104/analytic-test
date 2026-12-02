<!-- resources/views/orders/checkout.blade.php -->
@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('orders.store') }}" class="bg-white p-6 rounded shadow max-w-lg mx-auto space-y-4">
    @csrf
    <h1 class="text-2xl font-bold">Confirmar compra</h1>
    <ul class="divide-y">
        @foreach($items as $item)
            <li class="py-2 flex justify-between">
                <span>{{ $item->product->name }} (x{{ $item->quantity }})</span>
                <span>{{ number_format($item->product->price * $item->quantity, 2) }} €</span>
            </li>
        @endforeach
    </ul>
    <p class="text-xl font-bold text-right">Total a pagar: {{ number_format($total, 2) }} €</p>
    <input type="text" name="shipping_address" value="{{ auth()->user()->address }}" placeholder="Dirección de envío" required class="w-full border rounded px-3 py-2">
    <button class="bg-green-600 text-white w-full py-2.5 rounded font-semibold">Pagar y finalizar pedido</button>
</form>
@endsection