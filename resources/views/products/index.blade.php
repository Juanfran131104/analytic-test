@extends('layouts.app')

@section('content')
<form method="GET" action="{{ route('products.index') }}" class="bg-white p-4 rounded shadow mb-6 grid grid-cols-1 md:grid-cols-5 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar producto..." class="border rounded px-3 py-2">
    <select name="category" class="border rounded px-3 py-2">
        <option value="">Todas las categorías</option>
        @foreach($categories as $category)
            <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
        @endforeach
    </select>
    <input type="number" step="0.01" name="min_price" value="{{ request('min_price') }}" placeholder="Precio mín." class="border rounded px-3 py-2">
    <input type="number" step="0.01" name="max_price" value="{{ request('max_price') }}" placeholder="Precio máx." class="border rounded px-3 py-2">
    <div class="flex gap-2">
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded w-full">Filtrar</button>
        <a href="{{ route('products.index') }}" class="bg-gray-200 px-3 py-2 rounded">Limpiar</a>
    </div>
</form>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @forelse($products as $product)
        <div class="bg-white rounded shadow p-4 flex flex-col justify-between">
            <div>
                <span class="text-xs bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded">{{ $product->category }}</span>
                <h2 class="text-lg font-bold mt-2">{{ $product->name }}</h2>
                <p class="text-gray-600 text-sm mt-1 line-clamp-2">{{ $product->description }}</p>
            </div>
            <div class="mt-4 flex justify-between items-center">
                <span class="text-xl font-bold text-indigo-600">{{ number_format($product->price, 2) }} €</span>
                <a href="{{ route('products.show', $product) }}" class="bg-gray-900 text-white px-3 py-1.5 rounded text-sm">Ver producto</a>
            </div>
        </div>
    @empty
        <p class="col-span-3 text-center text-gray-500">No hay productos con esos filtros.</p>
    @endforelse
</div>
@endsection