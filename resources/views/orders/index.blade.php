<!-- resources/views/orders/index.blade.php -->
@extends('layouts.app')
@section('content')
<div class="space-y-4">
    <h1 class="text-2xl font-bold">Historial de Pedidos</h1>
    @forelse($orders as $order)
        <div class="bg-white p-5 rounded shadow">
            <div class="flex justify-between items-center border-b pb-2 mb-3">
                <div>
                    <span class="font-bold">Pedido #{{ $order->id }}</span>
                    <span class="text-sm text-gray-500 ml-2">Envío: {{ $order->shipping_address }}</span>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 uppercase">
                    Estado: {{ $order->shipping_status }}
                </span>
            </div>
            <ul class="text-sm space-y-1">
                @foreach($order->items as $item)
                    <li class="flex justify-between">
                        <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                        <span>{{ number_format($item->unit_price * $item->quantity, 2) }} €</span>
                    </li>
                @endforeach
            </ul>
            <p class="text-right font-bold mt-3">Total: {{ number_format($order->total, 2) }} €</p>
        </div>
    @empty
        <p class="text-gray-500">Aún no has realizado ningún pedido.</p>
    @endforelse
</div>
@endsection