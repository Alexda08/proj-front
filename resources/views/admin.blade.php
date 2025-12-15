<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Admin Panel</h2>
                <nav class="space-y-2">
                    <a href="{{ route('admin.modules') }}" class="block px-4 py-2 rounded hover:bg-gray-200">Modulos</a>
                    <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">Usuarios</a>
                    <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">Productos</a>
                    <a href="{{ route('logout') }}" class="block px-4 py-2 rounded text-red-600 hover:bg-red-100 font-semibold">
                        Cerrar Sesión
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-10">
            <h1 class="text-3xl font-bold mb-6">Bienvenido al Panel de Administración</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold">Total Usuarios</h2>
                    <p class="text-2xl mt-2 text-blue-600">123</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold">Pedidos Hoy</h2>
                    <p class="text-2xl mt-2 text-green-600">45</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold">Productos Activos</h2>
                    <p class="text-2xl mt-2 text-purple-600">87</p>
                </div>
            </div>

            <!-- Active Modules Section -->
            <section class="bg-white rounded-lg shadow p-6">
                <h2 class="text-2xl font-bold mb-4">Módulos Activos</h2>
                @if (isset($modules) && count($modules) > 0)
                    <ul class="list-disc pl-5">
                        @foreach ($modules['data'] as $module)
                            <li class="mb-2">
                                <span class="font-semibold">{{ $module['module']['name'] }}</span>:
                                <span class="px-2 py-1 rounded text-sm {{ $module['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $module['is_active'] ? 'Activado' : 'Desactivado' }}
                                </span>
                                <form method="POST" action="{{ route('module.toggle', $module['module_id']) }}">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 rounded font-semibold {{ $module['is_active'] ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $module['is_active'] ? 'Desactivar' : 'Activar' }}
                                    </button>
                                </form>

                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-500">No hay módulos activos.</p>
                @endif
            </section>

        </main>
    </div>

</body>
</html>
