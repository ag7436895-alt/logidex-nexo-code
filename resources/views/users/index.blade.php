@extends('layout')

@section('content')
<div class="bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-white">Gestión de Usuarios</h2>
        <a href="{{ url('/usuarios/create') }}" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded transition">
            + Nuevo Usuario
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-900 border border-green-700 text-green-200 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-900 border border-red-700 text-red-200 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-700 text-gray-300 border-b border-gray-600">
                    <th class="p-3">Nombre</th>
                    <th class="p-3">Correo</th>
                    <th class="p-3">Rol</th>
                    <th class="p-3 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="border-b border-gray-700 hover:bg-gray-750 text-gray-200">
                    <td class="p-3 font-semibold">{{ $user->name }}</td>
                    <td class="p-3">{{ $user->email }}</td>
                    <td class="p-3">
                        @if($user->role === 'admin')
                            <span class="bg-purple-600 text-white text-xs px-2 py-1 rounded">Administrador</span>
                        @else
                            <span class="bg-gray-600 text-white text-xs px-2 py-1 rounded">Empleado</span>
                        @endif
                    </td>
                    <td class="p-3 text-center flex justify-center gap-2">
                        <a href="{{ url('/usuarios/'.$user->id.'/edit') }}" class="bg-yellow-600 hover:bg-yellow-500 text-white px-3 py-1 rounded text-sm transition">Editar</a>
                        
                        @if($user->id !== Auth::id())
                        <form action="{{ url('/usuarios/'.$user->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 hover:bg-red-500 text-white px-3 py-1 rounded text-sm transition">Eliminar</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection