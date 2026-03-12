@extends('layout')

@section('content')
<div class="max-w-md mx-auto bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700">
    <h2 class="text-2xl font-bold mb-6 text-white">Editar Producto: {{ $product->name }}</h2>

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

    <form action="{{ url('/productos/'.$product->id) }}" method="POST">
        @csrf
        @method('PUT') <div class="mb-4">
            <label class="block text-gray-300 text-sm font-bold mb-2">Nombre del Producto</label>
            <input type="text" name="name" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white" value="{{ old('name', $product->name) }}">
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 text-sm font-bold mb-2">Categoría</label>
            <select name="type" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white">
                <option value="Refrigeración" {{ $product->type == 'Refrigeración' ? 'selected' : '' }}>Refrigeración</option>
                <option value="Lavado y Secado" {{ $product->type == 'Lavado y Secado' ? 'selected' : '' }}>Lavado y Secado</option>
                <option value="Cocina" {{ $product->type == 'Cocina' ? 'selected' : '' }}>Cocina</option>
                <option value="Microondas" {{ $product->type == 'Microondas' ? 'selected' : '' }}>Microondas</option>
                <option value="Lavaplatos" {{ $product->type == 'Lavaplatos' ? 'selected' : '' }}>Lavaplatos / Lavavajillas</option>
                <option value="Climatización" {{ $product->type == 'Climatización' ? 'selected' : '' }}>Climatización</option>
                <option value="Electrodomésticos Menores" {{ $product->type == 'Electrodomésticos Menores' ? 'selected' : '' }}>Electrodomésticos Menores</option>
                <option value="Refacciones" {{ $product->type == 'Refacciones' ? 'selected' : '' }}>Refacciones y Accesorios</option>
                <option value="Otros" {{ $product->type == 'Otros' ? 'selected' : '' }}>Otros</option>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-300 text-sm font-bold mb-2">Precio</label>
                <input type="number" step="0.01" name="price" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white" value="{{ old('price', $product->price) }}">
            </div>
            <div>
                <label class="block text-gray-300 text-sm font-bold mb-2">Stock Actual</label>
                <input type="number" name="stock" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white" value="{{ old('stock', $product->stock) }}">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-red-400 text-sm font-bold mb-2">Stock Mínimo</label>
            <input type="number" name="min_stock" class="w-full px-3 py-2 bg-gray-700 border border-red-900 rounded-lg text-white" value="{{ old('min_stock', $product->min_stock) }}">
        </div>

        <button type="submit" class="w-full bg-yellow-600 text-white font-bold py-2 px-4 rounded hover:bg-yellow-500 transition duration-300">
            Actualizar Producto
        </button>
    </form>
</div>
@endsection