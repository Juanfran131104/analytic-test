@extends('layouts.app')

@section('content')
<div class="bg-white rounded shadow p-6 max-w-3xl mx-auto">
    <span class="text-xs bg-indigo-100 text-indigo-800 px-2 py-1 rounded">{{ $product->category }}</span>
    <h1 class="text-3xl font-bold mt-2">{{ $product->name }}</h1>
    <p class="text-2xl text-indigo-600 font-semibold my-3">{{ number_format($product->price, 2) }} €</p>
    <p class="text-gray-700 leading-relaxed mb-6">{{ $product->description }}</p>
    <p class="text-sm text-gray-500 mb-4">Stock disponible: {{ $product->stock }} unidades</p>

    @auth
        <form method="POST" action="{{ route('cart.add', $product) }}" class="flex gap-3">
            @csrf
            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="border rounded px-3 py-2 w-24">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-semibold">Añadir al carrito</button>
        </form>
    @else
        <p class="text-sm text-amber-700 bg-amber-50 p-3 rounded">
            <a href="{{ route('login') }}" class="underline font-semibold">Inicia sesión</a> para añadir productos al carrito.
        </p>
    @endauth
</div>
@endsection