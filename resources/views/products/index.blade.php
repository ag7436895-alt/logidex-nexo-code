@extends('layout')

@section('content')
<div class="bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-white">Inventario Logidex</h2>
        <a href="{{ url('/productos/create') }}" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded transition">
            + Nuevo Producto
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-900 border border-green-700 text-green-200 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @php
        // Filtramos cuántos productos tienen el stock igual o menor a su límite
        $lowStockProducts = $products->filter(function($p) { return $p->stock <= $p->min_stock; });
    @endphp

    @if($lowStockProducts->count() > 0)
        <div class="bg-red-900 border border-red-700 text-red-100 px-4 py-3 rounded mb-6 flex items-center gap-3 shadow">
            <span class="text-2xl">⚠️</span>
            <div>
                <strong class="font-bold">¡Atención!</strong> Tienes {{ $lowStockProducts->count() }} producto(s) a punto de agotarse. Revisa la tabla.
            </div>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-700 text-gray-300 border-b border-gray-600">
                    <th class="p-3">ID</th>
                    <th class="p-3">Nombre</th>
                    <th class="p-3">Categoría</th>
                    <th class="p-3">Precio</th>
                    <th class="p-3">Stock Actual</th>
                    <th class="p-3 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="border-b border-gray-700 hover:bg-gray-750 text-gray-200">
                    <td class="p-3">{{ $product->id }}</td>
                    <td class="p-3 font-semibold">{{ $product->name }}</td>
                    <td class="p-3">
                        <span class="bg-gray-600 text-xs px-2 py-1 rounded">{{ $product->type }}</span>
                    </td>
                    <td class="p-3">${{ number_format($product->price, 2) }}</td>
                    
                    <td class="p-3">
                        @if($product->stock <= $product->min_stock)
                            <span class="bg-red-600 text-white text-xs px-2 py-1 rounded font-bold shadow animate-pulse">
                                {{ $product->stock }} (Bajo)
                            </span>
                        @else
                            <span class="text-green-400 font-bold text-lg">
                                {{ $product->stock }}
                            </span>
                        @endif
                    </td>
                    
                    <td class="p-3 text-center flex justify-center gap-2">
                        <a href="{{ url('/productos/'.$product->id.'/edit') }}" class="bg-yellow-600 hover:bg-yellow-500 text-white px-3 py-1 rounded text-sm transition">Editar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection