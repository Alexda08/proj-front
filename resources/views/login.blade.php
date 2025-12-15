<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Login</title>

        <!-- Tailwind CDN -->
        <script src="https://cdn.tailwindcss.com"></script>

    </head>
    <body class="bg-gray-100 flex items-center justify-center min-h-screen">

        <div class="bg-white p-8 rounded shadow-md w-full max-w-sm">
            <h1 class="mb-6 text-2xl font-bold text-center">Iniciar sesión</h1>

            <!-- Formulario -->
            <form method="POST" action="{{ route('doLogin') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block mb-1 font-medium">Email</label>
                    <input type="email" name="email" id="email" required class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('email')}}"/>
                </div>

                <div>
                    <label for="password" class="block mb-1 font-medium">Password</label>
                    <input type="password" name="password" id="password" required class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>

                <div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition-colors">
                        Iniciar sesión
                    </button>
                </div>

                <!-- Mostrar errores -->
                @if ($errors->any())
                    <div class="text-red-600 text-sm mt-4">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

            </form>
        </div>

    </body>
</html>
