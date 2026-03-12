@extends('layout')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-white">Panel de Control</h2>
    <p class="text-gray-400">Bienvenido de nuevo, {{ Auth::user()->name }}. Aquí está el resumen de tu negocio.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <div class="bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700 border-l-4 border-l-green-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-400 text-sm font-bold uppercase">Ingresos Totales</p>
                <h3 class="text-2xl font-bold text-white mt-1">${{ number_format($totalSales, 2) }}</h3>
            </div>
            <div class="text-green-500 text-3xl"></div>
        </div>
        <p class="text-xs text-gray-500 mt-2">En {{ $salesCount }} ventas realizadas</p>
    </div>

    <div class="bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700 border-l-4 border-l-blue-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-400 text-sm font-bold uppercase">Inventario</p>
                <h3 class="text-2xl font-bold text-white mt-1">{{ $totalProducts }}</h3>
            </div>
            <div class="text-blue-500 text-3xl"></div>
        </div>
        <p class="text-xs text-gray-500 mt-2">Productos en catálogo</p>
    </div>

    <div class="bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700 border-l-4 {{ $lowStockCount > 0 ? 'border-l-red-500' : 'border-l-gray-600' }}">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-400 text-sm font-bold uppercase">Stock Crítico</p>
                <h3 class="text-2xl font-bold {{ $lowStockCount > 0 ? 'text-red-400' : 'text-white' }} mt-1">{{ $lowStockCount }}</h3>
            </div>
            <div class="{{ $lowStockCount > 0 ? 'text-red-500' : 'text-gray-500' }} text-3xl"></div>
        </div>
        <p class="text-xs text-gray-500 mt-2">Productos por agotarse</p>
    </div>

    @if(Auth::user()->role === 'admin')
    <div class="bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700 border-l-4 border-l-purple-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-400 text-sm font-bold uppercase">Personal</p>
                <h3 class="text-2xl font-bold text-white mt-1">{{ $totalUsers }}</h3>
            </div>
            <div class="text-purple-500 text-3xl"></div>
        </div>
        <p class="text-xs text-gray-500 mt-2">Usuarios registrados</p>
    </div>
    @endif

</div>

<div class="bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700">
    <h3 class="text-xl font-bold text-white mb-4">Accesos Rápidos</h3>
    <div class="flex gap-4">
        <a href="{{ url('/ventas/create') }}" class="bg-green-600 hover:bg-green-500 text-white font-bold py-3 px-6 rounded-lg transition shadow-lg flex items-center gap-2">
             Nueva Venta
        </a>
        <a href="{{ url('/productos/create') }}" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 px-6 rounded-lg transition shadow-lg flex items-center gap-2">
             Registrar Producto
        </a>
    </div>
</div>
@endsection