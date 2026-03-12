<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Logidex</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { background-color: #111827; }</style>
</head>
<body class="flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-gray-800 rounded-lg shadow-lg p-8 border border-gray-700">
        <h2 class="text-2xl font-bold text-white text-center mb-6">Crear Cuenta</h2>

        @if ($errors->any())
            <div class="bg-red-500 text-white p-3 rounded mb-4 text-sm font-bold">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/registro') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-bold mb-2">Nombre Completo</label>
                <input type="text" name="name" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white" value="{{ old('name') }}" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-bold mb-2">Correo Electrónico</label>
                <input type="email" name="email" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white" value="{{ old('email') }}" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-bold mb-2">Contraseña</label>
                <input type="password" name="password" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-bold mb-2">Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" class="shadow border border-gray-600 bg-gray-700 rounded w-full py-2 px-3 text-white" required>
            </div>

            <button type="submit" class="w-full bg-green-600 hover:bg-green-500 text-white font-bold py-2 px-4 rounded transition">
                Registrarse
            </button>
        </form>

        <p class="text-center text-gray-400 text-sm mt-6">
            ¿Ya tienes cuenta? <a href="{{ url('/login') }}" class="text-blue-400 hover:text-blue-300">Inicia sesión</a>
        </p>
    </div>

</body>
</html>