<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MISS KANO - Detalle de Ventas</title>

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

        .btn-success {
            background: linear-gradient(135deg, #10B981 0%, #34D399 100%);
            transition: all 0.3s ease;
            border: none;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #34D399 0%, #10B981 100%);
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #EF4444 0%, #F87171 100%);
            transition: all 0.3s ease;
            border: none;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #F87171 0%, #EF4444 100%);
            transform: translateY(-2px);
        }

        .btn-info {
            background: linear-gradient(135deg, #3B82F6 0%, #60A5FA 100%);
            transition: all 0.3s ease;
            border: none;
        }

        .btn-info:hover {
            background: linear-gradient(135deg, #60A5FA 0%, #3B82F6 100%);
            transform: translateY(-2px);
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

        .pagination .page-link {
            color: #6A0DAD;
            border: 1px solid #D8BFD8;
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #6A0DAD 0%, #8A4FFF 100%);
            border-color: #6A0DAD;
        }

        .search-container {
            position: relative;
            margin-bottom: 20px;
        }

        .search-input {
            padding-right: 40px;
        }

        .search-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6A0DAD;
        }

        .amount-badge {
            background: linear-gradient(135deg, #10B981 0%, #34D399 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.875rem;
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
    <a href="{{ url('/') }}" class="flex items-center no-underline hover:opacity-80 transition-opacity">
        <div class="w-12 h-12 rounded-full bg-white p-1 shadow-lg flex items-center justify-center mr-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-primary" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 2a8 8 0 100 16 8 8 0 000-16zM8 8a2 2 0 114 0 2 2 0 01-4 0zm2 6a6 6 0 01-6-6h12a6 6 0 01-6 6z" clip-rule="evenodd" />
            </svg>
        </div>
        <span class="text-xl font-bold logo-text">MISS KANO POS</span>
    </a>
</div>

<!-- Menú de navegación superior -->
<nav class="absolute top-6 right-6 z-20">
    <div class="flex items-center space-x-4">
{{--        <a href="{{ route('dashboard') }}" class="text-purple-primary hover:text-purple-secondary text-sm font-semibold transition-colors">--}}
{{--            Dashboard--}}
{{--        </a>--}}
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
                <div>
                    <h1 class="text-3xl font-bold logo-text">{{ __('Detalle de Ventas') }}</h1>
                    <p class="text-purple-secondary mt-2">Gestión de items de ventas registradas</p>
                </div>
                <a href="{{ route('detalleventa.create') }}" class="btn-primary text-white font-semibold py-2 px-4 rounded-full flex items-center">
                    <i class="fas fa-plus mr-2"></i> {{ __('Nuevo Detalle') }}
                </a>
            </div>

            <!-- Estadísticas rápidas -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white bg-opacity-80 rounded-2xl p-4 text-center">
                    <div class="text-2xl font-bold text-purple-primary">{{ $detalleventas->total() }}</div>
                    <div class="text-sm text-gray-600">Total Items</div>
                </div>
                <div class="bg-white bg-opacity-80 rounded-2xl p-4 text-center">
                    <div class="text-2xl font-bold text-purple-primary">${{ number_format($detalleventas->sum('subtotal'), 2) }}</div>
                    <div class="text-sm text-gray-600">Total Ventas</div>
                </div>
                <div class="bg-white bg-opacity-80 rounded-2xl p-4 text-center">
                    <div class="text-2xl font-bold text-purple-primary">{{ $detalleventas->unique('venta_id')->count() }}</div>
                    <div class="text-sm text-gray-600">Ventas Únicas</div>
                </div>
                <div class="bg-white bg-opacity-80 rounded-2xl p-4 text-center">
                    <div class="text-2xl font-bold text-purple-primary">{{ $detalleventas->sum('cantidad') }}</div>
                    <div class="text-sm text-gray-600">Productos Vendidos</div>
                </div>
            </div>

            <!-- Barra de búsqueda -->
            <div class="search-container">
                <input type="text" id="search-input" placeholder="Buscar en detalles de ventas..." class="w-full p-3 rounded-full border border-purple-200 focus:outline-none focus:ring-2 focus:ring-purple-primary search-input">
                <i class="fas fa-search search-icon"></i>
            </div>

            @if ($message = Session::get('success'))
                <div class="alert-success rounded-lg p-4 mb-6 text-green-800 flex items-center" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <p class="font-medium">{{ $message }}</p>
                </div>
            @endif

            <div class="table-purple rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold">#</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Venta ID</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Producto ID</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Cantidad</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Precio Unitario</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Subtotal</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold">Acciones</th>
                        </tr>
                        </thead>
                        <tbody id="detalleventas-table-body" class="divide-y divide-gray-200">
                        @foreach ($detalleventas as $detalleventa)
                            <tr class="hover:bg-lilac/30 transition-all duration-300">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">{{ ++$i }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    <span class="amount-badge">Venta #{{ $detalleventa->venta_id }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    Producto #{{ $detalleventa->producto_id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                                {{ $detalleventa->cantidad }} und
                                            </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-semibold">
                                    ${{ number_format($detalleventa->precio_unitario, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-bold text-green-600">
                                    ${{ number_format($detalleventa->subtotal, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('detalleventas.show', $detalleventa->id) }}" class="btn-info text-white py-1 px-3 rounded-full text-xs flex items-center">
                                            <i class="fas fa-eye mr-1"></i> {{ __('Ver') }}
                                        </a>
                                        <a href="{{ route('detalleventas.edit', $detalleventa->id) }}" class="btn-success text-white py-1 px-3 rounded-full text-xs flex items-center">
                                            <i class="fas fa-edit mr-1"></i> {{ __('Editar') }}
                                        </a>
                                        <form action="{{ route('detalleventas.destroy', $detalleventa->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger text-white py-1 px-3 rounded-full text-xs flex items-center" onclick="return confirm('¿Estás seguro de que quieres eliminar este detalle de venta?')">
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

            <div class="mt-6 flex justify-between items-center">
                <div class="text-sm text-gray-600">
                    Mostrando {{ $detalleventas->firstItem() }} a {{ $detalleventas->lastItem() }} de {{ $detalleventas->total() }} resultados
                </div>
                <div class="glass-effect px-6 py-3 rounded-full">
                    {!! $detalleventas->withQueryString()->links() !!}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Búsqueda en el frontend
        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const filas = document.querySelectorAll('#detalleventas-table-body tr');

                filas.forEach(fila => {
                    const ventaId = fila.cells[1].textContent.toLowerCase();
                    const productoId = fila.cells[2].textContent.toLowerCase();
                    const cantidad = fila.cells[3].textContent.toLowerCase();

                    if (ventaId.includes(searchTerm) || productoId.includes(searchTerm) || cantidad.includes(searchTerm)) {
                        fila.style.display = '';
                    } else {
                        fila.style.display = 'none';
                    }
                });
            });
        }

        // Aplicar estilos a la paginación
        const paginationLinks = document.querySelectorAll('.pagination a');
        paginationLinks.forEach(link => {
            link.classList.add('page-link');
            link.parentElement.classList.add('page-item');
        });

        // Efecto de carga suave
        const tableRows = document.querySelectorAll('#detalleventas-table-body tr');
        tableRows.forEach((row, index) => {
            row.style.animationDelay = `${index * 0.1}s`;
            row.classList.add('animate__animated', 'animate__fadeInUp');
        });
    });

    // Función para exportar datos (puedes implementar luego)
    function exportarDetalleVentas() {
        alert('Función de exportación en desarrollo...');
    }
</script>

<!-- Animate.css para animaciones -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</body>
</html>
