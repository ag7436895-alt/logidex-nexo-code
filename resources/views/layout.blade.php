<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logidex / Nexo Code</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #111827; color: white; } /* Fondo oscuro Tailwind (gray-900) */
    </style>
</head>
<body class="bg-gray-900 font-sans antialiased min-h-screen">

   <nav class="bg-gray-800 p-4 shadow-md border-b border-gray-700">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ url('/productos') }}" class="text-xl font-bold text-white flex items-center gap-2">
                📦 SendEx <span class="text-xs text-gray-400 font-normal">by Nexo Code</span>
            </a>
            
            <div class="flex gap-4 items-center text-sm font-semibold">
               @if(Auth::user()->role === 'admin')
                    <a href="{{ url('/dashboard') }}" class="text-yellow-400 hover:text-yellow-300 transition">Dashboard</a>
                @endif
                <a href="{{ url('/productos') }}" class="text-gray-300 hover:text-white transition">Inventario</a>
                <a href="{{ url('/ventas/create') }}" class="text-green-400 hover:text-green-300 transition">Vender</a>
                <a href="{{ url('/ventas') }}" class="text-gray-300 hover:text-white transition">Historial</a>
                
                @if(Auth::user()->role === 'admin')
                    <a href="{{ url('/usuarios') }}" class="text-purple-400 hover:text-purple-300 transition">Usuarios</a>
                @endif


                <a href="{{ url('/productos/create') }}" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded shadow transition ml-2">
                    + Producto
                </a>


                @auth
                    <div class="ml-4 pl-4 border-l border-gray-600 flex items-center gap-3">
                        <span class="text-blue-400 font-bold">👤 {{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-400 hover:text-red-300 transition text-xs border border-red-500 rounded px-2 py-1">Salir</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-8 p-4">
        @yield('content')
    </div>

</body>
</html>