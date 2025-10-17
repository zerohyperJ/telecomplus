@extends('layouts.app')

@section('title', 'Login - TelecomPlus S.A.S.')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-200 via-purple-100 to-pink-100 py-12 px-4 sm:px-6 lg:px-8">
    <!-- Logo -->
    <div class="absolute top-8 left-8">
        <div class="text-3xl font-bold text-purple-600">
            TELECOMPLUS<span class="text-purple-400">SAS</span>
        </div>
    </div>

    <!-- Login Card -->
    <div class="flex items-center justify-center min-h-screen">
        <div class="max-w-md w-full">
            <div class="bg-white rounded-2xl shadow-2xl p-8 border border-purple-100">
                <div class="mb-8 text-center">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Bienvenido</h2>
                    <p class="text-gray-600">Ingresa tus credenciales para continuar</p>
                </div>
                
                @if(session('error'))
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6">
                        <p class="font-medium">{{ session('error') }}</p>
                    </div>
                @endif

                <form action="{{ route('web.login.post') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Correo electrónico
                        </label>
                        <input id="email" name="email" type="email" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all" 
                               placeholder="tu@email.com">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            Contraseña
                        </label>
                        <input id="password" name="password" type="password" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all" 
                               placeholder="••••••••">
                    </div>

                    <button type="submit" 
                            class="w-full py-3 px-4 bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        Iniciar Sesión
                    </button>
                </form>
                
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        ¿No tienes cuenta? 
                        <a href="{{ route('web.register') }}" class="text-purple-600 hover:text-purple-700 font-semibold hover:underline">
                            Regístrate aquí
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
