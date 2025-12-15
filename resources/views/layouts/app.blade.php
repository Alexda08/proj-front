<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Home</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">

        <!-- Tailwind CDN -->
        <script src="https://cdn.tailwindcss.com"></script>

    </head>
    <body class="bg-gray-100 min-h-screen flex flex-col">

        <!-- Header -->
        <header class="bg-white shadow">
            <div class="container mx-auto px-4 py-4 flex justify-between items-center">
                <h1 class="text-xl font-bold">Mi Aplicación</h1>
                <nav class="flex space-x-4">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600">Home</a>
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">Login</a>
                </nav>
            </div>
        </header>

        @yield('content')

        <!-- Footer (opcional) -->
        <footer class="bg-white shadow mt-auto">
            <div class="container mx-auto px-4 py-4 text-center text-gray-500">
                &copy; {{ date('Y') }} Mi Aplicación. Todos los derechos reservados.
            </div>
        </footer>

    </body>
</html>
