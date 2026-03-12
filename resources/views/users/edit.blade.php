@extends('layout')

@section('content')
<div class="max-w-md mx-auto bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700">
    <h2 class="text-2xl font-bold mb-6 text-white">Editar Usuario</h2>

    @if ($errors->any())
        <div class="bg-red-500 text-white p-3 rounded mb-4 text-sm font-bold">
            <ul class="list-disc pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/usuarios/'.$user->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block text-gray-300 text-sm font-bold mb-2">Nombre Completo</label>
            <input type="text" name="name" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 text-sm font-bold mb-2">Correo Electrónico</label>
            <input type="email" name="email" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 text-sm font-bold mb-2">Nueva Contraseña <span class="text-xs text-gray-500 font-normal">(Opcional)</span></label>
            <input type="password" name="password" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white" placeholder="Déjalo en blanco para no cambiarla">
        </div>

        <div class="mb-6">
            <label class="block text-gray-300 text-sm font-bold mb-2">Nivel de Acceso</label>
            <select name="role" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white" required>
                <option value="empleado" {{ $user->role == 'empleado' ? 'selected' : '' }}>Empleado</option>
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrador</option>
            </select>
        </div>

        <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-500 text-white font-bold py-2 px-4 rounded transition">
            Actualizar Usuario
        </button>
    </form>
</div>
@endsection