
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MISS KANO - Dashboard</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'purple-primary': '#6A0DAD',
                        'purple-secondary': '#8A4FFF',
                        'purple-light': '#C4A1FF',
                        'lilac': '#D8BFD8',
                        'ice-blue': '#F0F8FF',
                    }
                }
            }
        }
    </script>
    <style type="text/css">
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #F0F8FF 0%, #D8BFD8 50%, #8A4FFF 100%);
            background-attachment: fixed;
            min-height: 100vh;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(106, 13, 173, 0.2);
            border-radius: 20px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6A0DAD 0%, #8A4FFF 100%);
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #8A4FFF 0%, #6A0DAD 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(106, 13, 173, 0.3);
        }

        .logo-text {
            background: linear-gradient(135deg, #6A0DAD 0%, #8A4FFF 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 2px 4px rgba(106, 13, 173, 0.2);
        }

        .alert-success {
            background-color: rgba(213, 245, 227, 0.8);
            border-left: 4px solid #10B981;
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0px); }
        }

        .card-header {
            border-bottom: 1px solid #D8BFD8;
        }

        .dashboard-card {
            transition: all 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(106, 13, 173, 0.2);
        }
    </style>
</head>
<body>
<div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
    <div class="absolute -top-24 -left-24 w-80 h-80 bg-purple-300 rounded-full opacity-20"></div>
    <div class="absolute top-1/3 -right-16 w-64 h-64 bg-purple-secondary rounded-full opacity-30"></div>
    <div class="absolute bottom-0 left-1/4 w-72 h-72 bg-lilac rounded-full opacity-40"></div>
</div>

<div class="absolute top-6 left-6 z-20 flex items-center">
    <div class="w-12 h-12 rounded-full bg-white p-1 shadow-lg flex items-center justify-center mr-3">
        <img src="{{ asset('imagenes/miscano.jpg') }}" alt="Logo de MISS KANO" class="rounded-full shadow-md">

    </div>
    <span class="text-xl font-bold logo-text">MISS KANO POS</span>
</div>

<nav class="absolute top-6 right-6 z-20">
    <div class="flex items-center space-x-4">
        <!-- Menú desplegable -->
        <div class="relative group">
            <button class="text-purple-primary hover:text-purple-secondary text-sm font-semibold transition-colors flex items-center">
                Menú Principal
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-30">
                <div class="py-2">
                    <!-- Gestión de Productos -->
                    <div class="px-4 py-2 text-xs text-gray-500 uppercase font-bold">Productos</div>
                    <a href="{{ route('productos.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-primary">Alta de  Productos</a>
                    <a href="{{ route('stocks.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-primary">Control de Inventario</a>

                    <!-- Ventas -->
                    <div class="px-4 py-2 text-xs text-gray-500 uppercase font-bold mt-2">Ventas</div>
                    <a href="{{ route('detalleventa.create') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-primary">Nuevo Detalle Venta</a>

                    <a href="{{ route('ventas.create') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-primary">N</a>
                    <a href="{{ route('ventas.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-primary">Historial de Ventas</a>

{{--                    <!--                     <a href="{{ route('ventas.dia') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-primary">Ventas del Día</a>
 -->--}}

{{--                    <div class="px-4 py-2 text-xs text-gray-500 uppercase font-bold mt-2">Reportes</div>--}}
{{--                    <a href="{{ route('reportes.ventas') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-primary">Reporte de Ventas</a>--}}
{{--                    <a href="{{ route('reportes.inventario') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-primary">Reporte de Inventario</a>--}}
{{--                    <a href="{{ route('reportes.productos-mas-vendidos') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-primary">Productos Más Vendidos</a>--}}

                    <!-- Administración -->
                    <div class="px-4 py-2 text-xs text-gray-500 uppercase font-bold mt-2">Administración</div>
                    <a href="{{ route('users.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-primary">Usuarios</a>
                    <a href="{{ route('empresas.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-primary">Empresas</a>
                    <a href="{{ route('movimientos-inventario.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-primary">Movimientos</a>
                </div>
            </div>
        </div>

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="text-purple-primary hover:text-purple-secondary text-sm font-semibold transition-colors">
            Cerrar Sesión
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </div>
</nav>

<div class="container mx-auto p-4 pt-24 z-10">
    <div class="max-w-4xl mx-auto">
        <div class="glass-effect p-8 floating">
            <div class="card">
                <div class="card-header text-center py-4">
                    <h2 class="text-2xl font-semibold text-purple-primary">{{ __('¡Bienvenido al Sistema!') }}</h2>
                </div>

                <div class="card-body py-6">
                    @if (session('status'))
                        <div class="alert-success rounded-lg p-4 mb-6 text-green-800" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="text-center mb-8">
                        <p class="text-gray-700">{{ __('Has iniciado sesión correctamente en MISS KANO  .') }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                        <a href="{{ route('ventas.create') }}" class="dashboard-card glass-effect p-6 rounded-2xl text-center hover:no-underline">
                            <div class="w-16 h-16 mx-auto bg-purple-100 rounded-full flex items-center justify-center mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <h4 class="font-semibold text-purple-primary mb-2">Gestión de Ventas</h4>
                            <p class="text-sm text-gray-600">Administra tus ventas y transacciones</p>
                        </a>

                        <a href="{{ route('productos.index') }}" class="dashboard-card glass-effect p-6 rounded-2xl text-center hover:no-underline">
                            <div class="w-16 h-16 mx-auto bg-purple-100 rounded-full flex items-center justify-center mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <h4 class="font-semibold text-purple-primary mb-2">Inventario</h4>
                            <p class="text-sm text-gray-600">Controla tu stock y productos</p>
                        </a>

{{--                        <a href="{{ route('reportes.ventas') }}" class="dashboard-card glass-effect p-6 rounded-2xl text-center hover:no-underline">--}}
{{--                            <div class="w-16 h-16 mx-auto bg-purple-100 rounded-full flex items-center justify-center mb-4">--}}
{{--                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">--}}
{{--                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />--}}
{{--                                </svg>--}}
{{--                            </div>--}}
{{--                            <h4 class="font-semibold text-purple-primary mb-2">Reportes</h4>--}}
{{--                            <p class="text-sm text-gray-600">Genera reportes y estadísticas</p>--}}
{{--                        </a>--}}

                        <a href="{{ route('users.index') }}" class="dashboard-card glass-effect p-6 rounded-2xl text-center hover:no-underline">
                            <div class="w-16 h-16 mx-auto bg-purple-100 rounded-full flex items-center justify-center mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <h4 class="font-semibold text-purple-primary mb-2">Usuarios</h4>
                            <p class="text-sm text-gray-600">Administra usuarios del sistema</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
