<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>

        <linkpreconnect href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-gray-900 text-gray-100 min-h-screen flex flex-col selection:bg-indigo-500 selection:text-white">
        <!--Comentario de prueba --> 
        <div class="relative flex flex-col justify-center items-center min-h-screen bg-dots-darker bg-center selection:bg-red-500 selection:text-white overflow-hidden">
            
            @if (Route::has('login'))
                <div class="absolute top-0 right-0 p-6 text-right z-10 w-full">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-400 hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-indigo-500 transition">Resumen Financiero</a>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-gray-400 hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-indigo-500 transition">Iniciar Sesión</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-400 hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-indigo-500 transition">Registrarse</a>
                        @endif
                    @endauth
                </div>
            @endif

            <div class="max-w-7xl mx-auto p-6 lg:p-8 text-center">
                
                <div class="flex justify-center mb-8">
                   <x-application-logo class="w-24 h-24 fill-current text-indigo-500" />
                </div>

                <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-6xl mb-6">
                    Controla tus <span class="text-indigo-500">Finanzas</span>
                </h1>
                
                <p class="text-lg leading-8 text-gray-400 max-w-2xl mx-auto mb-10">
                    Gestiona tus cuentas, visualiza tu saldo y mantén el control total de tu dinero de forma sencilla y segura.
                </p>
                
                <div class="flex items-center justify-center gap-x-6">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
                            Ir a mi Panel
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
                            Empezar Gratis
                        </a>
                        <a href="{{ route('login') }}" class="text-sm font-semibold leading-6 text-gray-100 hover:text-indigo-400 transition">
                            Ya tengo cuenta <span aria-hidden="true">→</span>
                        </a>
                    @endauth
                </div>

                <div class="absolute bottom-6 left-0 w-full text-center text-xs text-gray-600">
                    &copy; {{ date('Y') }} {{ config('app.name') }}.
                </div>
            </div>
        </div>
    </body>
</html>