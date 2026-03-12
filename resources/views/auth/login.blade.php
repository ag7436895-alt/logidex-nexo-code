<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Logidex</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { background-color: #111827; }</style>
</head>
<body class="flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-gray-800 rounded-lg shadow-lg p-8 border border-gray-700">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white flex justify-center items-center gap-2">
                📦 SendEx
            </h1>
            <p class="text-gray-400 mt-2 text-sm">Ingresa tus credenciales para continuar</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-500 text-white p-3 rounded mb-4 text-sm font-bold text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-bold mb-2">Correo Electrónico</label>
                <input type="email" name="email" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-bold mb-2">Contraseña</label>
                <input type="password" name="password" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white" required>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded transition">
                Entrar al Sistema
            </button>
        </form>

        
    </div>

</body>
</html>