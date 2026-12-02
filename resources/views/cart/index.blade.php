<!-- resources/views/cart/index.blade.php -->
@extends('layouts.app')
@section('content')
<div class="bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Tu Carrito</h1>
    @forelse($items as $item)
        <div class="flex justify-between items-center border-b py-3">
            <div>
                <p class="font-semibold">{{ $item->product->name }}</p>
                <p class="text-sm text-gray-500">{{ number_format($item->product->price, 2) }} € / ud.</p>
            </div>
            <div class="flex items-center gap-3">
                <form method="POST" action="{{ route('cart.update', $item) }}" class="flex gap-1">
                    @csrf @method('PATCH')
                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="border rounded w-16 px-2 py-1">
                    <button class="bg-gray-200 px-2 py-1 rounded text-sm">Actualizar</button>
                </form>
                <form method="POST" action="{{ route('cart.remove', $item) }}">
                    @csrf @method('DELETE')
                    <button class="text-red-600 text-sm">Quitar</button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-gray-500">El carrito está vacío.</p>
    @endforelse

    @if($items->isNotEmpty())
        <div class="mt-6 flex justify-between items-center">
            <span class="text-xl font-bold">Total: {{ number_format($total, 2) }} €</span>
            <a href="{{ route('orders.checkout') }}" class="bg-green-600 text-white px-6 py-2 rounded font-semibold">Tramitar pedido</a>
        </div>
    @endif
</div>
@endsection