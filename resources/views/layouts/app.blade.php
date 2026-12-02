<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">
    <nav class="bg-white shadow mb-6">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('products.index') }}" class="text-xl font-bold text-indigo-600">MiTienda</a>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('products.index') }}" class="hover:text-indigo-600">Catálogo</a>
                @auth
                    <a href="{{ route('cart.index') }}" class="hover:text-indigo-600">
                        Carrito ({{ auth()->user()->cartItems()->sum('quantity') }})
                    </a>
                    <a href="{{ route('orders.index') }}" class="hover:text-indigo-600">Mis Pedidos</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-indigo-600">Mi Perfil</a>
                    @if(auth()->user()->is_admin)
                        <a href="/admin" class="bg-amber-500 text-white px-2 py-1 rounded">Admin Filament</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-red-600 hover:underline">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-indigo-600">Entrar</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-3 py-1.5 rounded">Crear cuenta</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 flex-1 w-full">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>