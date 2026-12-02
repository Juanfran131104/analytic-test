<!-- resources/views/profile/edit.blade.php -->
@extends('layouts.app')
@section('content')
<div class="max-w-md mx-auto space-y-6">
    <form method="POST" action="{{ route('profile.update') }}" class="bg-white p-6 rounded shadow space-y-4">
        @csrf @method('PUT')
        <h1 class="text-xl font-bold">Actualizar mis datos</h1>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border rounded px-3 py-2">
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full border rounded px-3 py-2">
        <input type="text" name="address" value="{{ old('address', $user->address) }}" placeholder="Dirección de envío" class="w-full border rounded px-3 py-2">
        <input type="password" name="password" placeholder="Nueva contraseña (opcional)" class="w-full border rounded px-3 py-2">
        <input type="password" name="password_confirmation" placeholder="Confirmar contraseña" class="w-full border rounded px-3 py-2">
        <button class="bg-indigo-600 text-white w-full py-2 rounded">Guardar cambios</button>
    </form>

    <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('¿Seguro que deseas eliminar tu cuenta?');" class="bg-white p-6 rounded shadow">
        @csrf @method('DELETE')
        <button class="bg-red-600 text-white w-full py-2 rounded">Eliminar mi cuenta</button>
    </form>
</div>
@endsection