@extends('layout')

@section('content')
<div class="bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-white">Historial de Ventas</h2>
        <a href="{{ url('/ventas/create') }}" class="bg-green-600 hover:bg-green-500 text-white font-bold py-2 px-4 rounded transition">
            + Nueva Venta
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-900 border border-green-700 text-green-200 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-700 text-gray-300 border-b border-gray-600">
                    <th class="p-3">Folio</th>
                    <th class="p-3">Fecha y Hora</th>
                    <th class="p-3">Artículos Vendidos</th>
                    <th class="p-3">Total</th>
                    <th class="p-3 text-center">Ticket</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                <tr class="border-b border-gray-700 hover:bg-gray-750 text-gray-200">
                    <td class="p-3 font-mono text-sm text-blue-400">{{ $sale->invoice_code }}</td>
                    <td class="p-3 text-sm">{{ $sale->created_at->format('d/m/Y h:i A') }}</td>
                    <td class="p-3 text-sm">
                        <ul class="list-disc pl-4 text-gray-400">
                            @foreach($sale->saleDetails as $detail)
                                <li>{{ $detail->quantity }}x {{ $detail->product->name ?? 'Producto Eliminado' }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="p-3 font-bold text-green-400">${{ number_format($sale->total, 2) }}</td>
                    <td class="p-3 text-center">
                        <a href="{{ route('ventas.ticket', $sale->id) }}" target="_blank" class="bg-red-600 hover:bg-red-500 text-white px-3 py-1 rounded text-sm transition shadow">
                            📄 PDF
                        </a>
                    </td>
                </tr>
                @endforeach

                @if($sales->isEmpty())
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500 italic">
                        Aún no hay ventas registradas en el sistema.
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection