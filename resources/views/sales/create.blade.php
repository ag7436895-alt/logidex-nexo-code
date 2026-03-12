@extends('layout')

@section('content')
<div class="max-w-md mx-auto bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700">
    <h2 class="text-2xl font-bold mb-6 text-white">Nueva Venta</h2>

    @if(session('success'))
        <div class="bg-green-900 border border-green-700 text-green-200 px-4 py-3 rounded relative mb-4 text-center">
            <p class="font-bold mb-2">{{ session('success') }}</p>
            <a href="{{ route('ventas.ticket', session('last_sale_id')) }}" target="_blank" class="inline-block bg-red-600 hover:bg-red-500 text-white font-bold py-2 px-4 rounded">
                📄 Descargar Ticket PDF
            </a>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-500 text-white p-4 rounded mb-4 font-bold">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ url('/ventas') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-300 text-sm font-bold mb-2">Seleccionar Producto</label>
            <select name="product_id" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white" required>
                <option value="" disabled selected>Elige un producto...</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">
                        {{ $product->name }} - ${{ number_format($product->price, 2) }} (Disp: {{ $product->stock }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 text-sm font-bold mb-2">Cantidad</label>
            <input type="number" name="quantity" min="1" value="1" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white" required>
        </div>

        <div class="mb-6 p-4 bg-gray-700 rounded-lg border border-gray-600">
            <label class="block text-green-400 text-sm font-bold mb-2"> Enviar Ticket por WhatsApp (Opcional)</label>
            <input type="text" name="whatsapp" placeholder="Ej: 529931234567" class="shadow border border-gray-500 bg-gray-800 rounded w-full py-2 px-3 text-white">
            <p class="text-xs text-gray-400 mt-1">Ingresa el número con código de país (Ej. 52 para México).</p>
        </div>

        <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 px-4 rounded hover:bg-green-500 transition duration-300 text-lg">
             Cobrar y Finalizar
        </button>
    </form>
</div>
@endsection