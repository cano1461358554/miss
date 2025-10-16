<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MISS KANO - Gestión de Stocks</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS CDN -->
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

        .table-purple {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            overflow: hidden;
        }

        .table-purple thead {
            background: linear-gradient(135deg, #6A0DAD 0%, #8A4FFF 100%);
            color: white;
        }

        .table-purple tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #E5E7EB;
        }

        .table-purple tbody tr:hover {
            background-color: rgba(216, 191, 216, 0.3);
            transform: translateX(5px);
        }

        .dashboard-card {
            transition: all 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(106, 13, 173, 0.2);
        }

        .action-btn {
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border-radius: 20px;
            padding: 8px 16px;
        }

        .view-btn {
            background: rgba(59, 130, 246, 0.1);
            color: #3B82F6;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .view-btn:hover {
            background: #3B82F6;
            color: white;
            transform: translateY(-1px);
        }

        .edit-btn {
            background: rgba(34, 197, 94, 0.1);
            color: #22C55E;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .edit-btn:hover {
            background: #22C55E;
            color: white;
            transform: translateY(-1px);
        }

        .delete-btn {
            background: rgba(239, 68, 68, 0.1);
            color: #EF4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .delete-btn:hover {
            background: #EF4444;
            color: white;
            transform: translateY(-1px);
        }

        .pagination .page-link {
            color: #6A0DAD;
            border: 1px solid #D8BFD8;
            margin: 0 2px;
            border-radius: 10px;
            padding: 8px 16px;
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #6A0DAD 0%, #8A4FFF 100%);
            border-color: #6A0DAD;
            color: white;
        }

        .status-indicator {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body>
<div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
    <div class="absolute -top-24 -left-24 w-80 h-80 bg-purple-300 rounded-full opacity-20"></div>
    <div class="absolute top-1/3 -right-16 w-64 h-64 bg-purple-secondary rounded-full opacity-30"></div>
    <div class="absolute bottom-0 left-1/4 w-72 h-72 bg-lilac rounded-full opacity-40"></div>
</div>

<!-- Logo en esquina superior izquierda -->
<div class="absolute top-6 left-6 z-20 flex items-center">
    <a href="{{ url('home') }}" class="flex items-center no-underline hover:opacity-80 transition-opacity">
        <div class="w-12 h-12 rounded-full bg-white p-1 shadow-lg flex items-center justify-center mr-3">
            <img src="{{ asset('imagenes/miscano.jpg') }}" alt="Logo de MISS KANO" class="w-full h-full rounded-full object-cover">
        </div>
        <span class="text-xl font-bold logo-text">MISS KANO POS</span>
    </a>
</div>

<!-- Menú de navegación superior -->
<nav class="absolute top-6 right-6 z-20">
    <div class="flex items-center space-x-4">
        <a href="{{ route('productos.index') }}" class="text-purple-primary hover:text-purple-secondary text-sm font-semibold transition-colors">
            Productos
        </a>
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
    <div class="max-w-7xl mx-auto">
        <div class="glass-effect p-8 floating">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold logo-text">{{ __('Gestión de Stocks') }}</h1>
                <a href="{{ route('stocks.create') }}" class="btn-primary text-white font-semibold py-2 px-4 rounded-full flex items-center">
                    <i class="fas fa-plus mr-2"></i> {{ __('Nuevo Stock') }}
                </a>
            </div>

            @if ($message = Session::get('success'))
                <div class="alert-success rounded-lg p-4 mb-6 text-green-800 flex items-center" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <p class="font-medium">{{ $message }}</p>
                </div>
            @endif

            <div class="table-purple rounded-2xl overflow-hidden mb-8">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                        <tr>
{{--                            <th class="px-6 py-4 text-left text-sm font-semibold">#</th>--}}
                            <th class="px-6 py-4 text-left text-sm font-semibold">Producto</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Cantidad</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Estado</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold">Acciones</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @foreach ($stocks as $stock)
                            <tr class="hover:bg-lilac/30 transition-all duration-300">
{{--                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">{{ ++$i }}</td>--}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-r from-purple-100 to-purple-200 rounded-full flex items-center justify-center mr-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                        <div>
                                            <!-- ESTA ES LA PARTE IMPORTANTE QUE MUESTRA LA DESCRIPCIÓN -->
                                            <span class="font-semibold text-gray-800 block">
                                                {{ $stock->producto->descripcion ?? 'Producto no encontrado' }}
                                            </span>
                                            <span class="text-xs text-gray-500">ID: {{ $stock->producto_id }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="status-indicator
                                        {{ $stock->cantidad > 50 ? 'bg-green-100 text-green-800' :
                                           ($stock->cantidad > 20 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $stock->cantidad }} unidades
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($stock->cantidad > 50)
                                        <span class="flex items-center text-green-600 font-medium">
                                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                            Suficiente
                                        </span>
                                    @elseif($stock->cantidad > 20)
                                        <span class="flex items-center text-yellow-600 font-medium">
                                            <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></span>
                                            Moderado
                                        </span>
                                    @else
                                        <span class="flex items-center text-red-600 font-medium">
                                            <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                            Bajo
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex justify-center space-x-2">
{{--                                        <a class="action-btn view-btn flex items-center" href="{{ route('stocks.show', $stock->id) }}">--}}
{{--                                            <i class="fas fa-eye mr-1"></i> {{ __('Ver') }}--}}
{{--                                        </a>--}}
                                        <a class="action-btn edit-btn flex items-center" href="{{ route('stocks.edit', $stock->id) }}">
                                            <i class="fas fa-edit mr-1"></i> {{ __('Editar') }}
                                        </a>
                                        <form action="{{ route('stocks.destroy', $stock->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete-btn flex items-center" onclick="return confirm('¿Estás seguro de que deseas eliminar este stock?')">
                                                <i class="fas fa-trash mr-1"></i> {{ __('Eliminar') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-center">
                <div class="glass-effect px-6 py-3 rounded-full">
                    {!! $stocks->withQueryString()->links() !!}
                </div>
            </div>
        </div>

        <!-- Tarjetas de estadísticas -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <div class="dashboard-card glass-effect p-6 rounded-2xl text-center">
                <div class="w-16 h-16 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h4 class="font-semibold text-gray-800 mb-2">Stock Total</h4>
                <p class="text-2xl font-bold text-purple-primary">{{ $stocks->sum('cantidad') }} unidades</p>
            </div>

            <div class="dashboard-card glass-effect p-6 rounded-2xl text-center">
                <div class="w-16 h-16 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <h4 class="font-semibold text-gray-800 mb-2">Productos con Stock</h4>
                <p class="text-2xl font-bold text-purple-primary">{{ $stocks->count() }}</p>
            </div>

            <div class="dashboard-card glass-effect p-6 rounded-2xl text-center">
                <div class="w-16 h-16 mx-auto bg-orange-100 rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h4 class="font-semibold text-gray-800 mb-2">Stock Bajo</h4>
                <p class="text-2xl font-bold text-purple-primary">{{ $stocks->where('cantidad', '<=', 20)->count() }}</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
