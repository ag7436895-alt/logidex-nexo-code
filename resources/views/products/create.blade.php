@extends('layout')

@section('content')
<div class="max-w-md mx-auto bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700">
    <h2 class="text-2xl font-bold mb-6 text-white">Registrar Nuevo Producto</h2>

    @if(session('success'))
        <div class="bg-green-900 border border-green-700 text-green-200 px-4 py-3 rounded relative mb-4">
            <strong class="font-bold">¡Excelente!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-500 text-white p-4 rounded mb-4">
            <p class="font-bold">¡Ups! Hay un problema:</p>
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/productos') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-300 text-sm font-bold mb-2" for="name">Nombre del Producto</label>
            <input type="text" name="name" id="name" 
                   class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white focus:outline-none focus:border-blue-500" 
                   value="{{ old('name') }}">
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 text-sm font-bold mb-2" for="type">Categoría del Producto</label>
            <select name="type" id="type" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white">
                <option value="" disabled selected>Selecciona una categoría...</option>
                <option value="Refrigeración">Refrigeración (Refrigeradores, Frigobares, Congeladores)</option>
                <option value="Lavado y Secado">Lavado y Secado (Lavadoras, Secadoras)</option>
                <option value="Cocina">Cocina (Estufas, Parrillas, Campanas, Hornos)</option>
                <option value="Microondas">Microondas</option>
                <option value="Lavaplatos">Lavaplatos / Lavavajillas</option>
                <option value="Climatización">Climatización (Aires acondicionados)</option>
                <option value="Electrodomésticos Menores">Electrodomésticos Menores (Tostadoras, Licuadoras)</option>
                <option value="Refacciones">Refacciones y Accesorios</option>
                <option value="Otros">Otros</option>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-300 text-sm font-bold mb-2">Precio</label>
                <input type="number" step="0.01" name="price" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white" value="{{ old('price') }}">
            </div>
            <div>
                <label class="block text-gray-300 text-sm font-bold mb-2">Stock Inicial</label>
                <input type="number" name="stock" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white" value="{{ old('stock') }}">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-red-400 text-sm font-bold mb-2">Alerta de Stock Mínimo</label>
            <input type="number" name="min_stock" class="w-full px-3 py-2 bg-gray-700 border border-red-900 rounded-lg text-white" placeholder="Ej: 5" value="{{ old('min_stock') }}">
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-500 transition duration-300">
            Guardar Producto
        </button>
    </form>
</div>
@endsection