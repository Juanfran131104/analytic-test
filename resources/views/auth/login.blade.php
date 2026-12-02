<!-- resources/views/auth/login.blade.php -->
@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('login') }}" class="bg-white p-6 rounded shadow max-w-md mx-auto space-y-4">
    @csrf
    <h1 class="text-xl font-bold">Iniciar sesión</h1>
    <input type="email" name="email" placeholder="Email" required class="w-full border rounded px-3 py-2">
    <input type="password" name="password" placeholder="Contraseña" required class="w-full border rounded px-3 py-2">
    @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    <button class="bg-indigo-600 text-white w-full py-2 rounded">Entrar</button>
</form>
@endsection