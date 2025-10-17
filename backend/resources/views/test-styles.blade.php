<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Styles - TelecomPlus</title>
    <script src="https://cdn.tailwindcss.com?v=3.4.1"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-lg max-w-md">
            <h1 class="text-3xl font-bold text-purple-600 mb-4">Test de Estilos</h1>
            <p class="text-gray-600 mb-4">Si ves este texto con estilos, Tailwind funciona correctamente.</p>
            
            <div class="space-y-2">
                <div class="bg-purple-100 p-3 rounded">
                    <span class="text-purple-800 font-semibold">✓ Colores funcionando</span>
                </div>
                <div class="bg-blue-100 p-3 rounded">
                    <span class="text-blue-800 font-semibold">✓ Espaciado funcionando</span>
                </div>
                <div class="bg-green-100 p-3 rounded">
                    <span class="text-green-800 font-semibold">✓ Bordes redondeados funcionando</span>
                </div>
            </div>
            
            <div class="mt-6">
                <a href="{{ route('web.login') }}" class="inline-block w-full text-center py-3 px-4 bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white font-semibold rounded-lg shadow-lg">
                    Ir al Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>
