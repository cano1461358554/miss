<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MISS KANO - Crear Stock</title>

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

        .btn-secondary {
            background: linear-gradient(135deg, #6B7280 0%, #9CA3AF 100%);
            transition: all 0.3s ease;
            border: none;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #9CA3AF 0%, #6B7280 100%);
            transform: translateY(-2px);
        }

        .logo-text {
            background: linear-gradient(135deg, #6A0DAD 0%, #8A4FFF 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 2px 4px rgba(106, 13, 173, 0.2);
        }

        .form-input {
            border: 1px solid #D8BFD8;
            border-radius: 12px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #6A0DAD;
            box-shadow: 0 0 0 2px rgba(106, 13, 173, 0.2);
        }

        .select-search-container {
            position: relative;
        }

        .select-search-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #D8BFD8;
            border-radius: 12px;
            background-color: white;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .select-search-options {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #D8BFD8;
            border-radius: 12px;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .select-search-option {
            padding: 12px 16px;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
        }

        .select-search-option:hover {
            background-color: #F0F8FF;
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
        <a href="{{ route('stocks.index') }}" class="text-purple-primary hover:text-purple-secondary text-sm font-semibold transition-colors">
            Stocks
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
    <div class="max-w-2xl mx-auto">
        <div class="glass-effect p-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold logo-text">{{ __('Crear Nuevo Stock') }}</h1>
                <a href="{{ route('stocks.index') }}" class="btn-secondary text-white font-semibold py-2 px-4 rounded-full flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> {{ __('Volver') }}
                </a>
            </div>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6" role="alert">
                    <strong class="font-bold">¡Error!</strong>
                    <ul class="mt-1 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('stocks.store') }}" role="form" class="space-y-6">
                @csrf

                <div class="space-y-4">
                    <!-- Selección de Producto -->
                    <div>
                        <label for="producto_id" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-box mr-2 text-purple-primary"></i>Seleccionar Producto
                        </label>
                        <div class="select-search-container">
                            <div class="select-search-input" id="producto-select" onclick="toggleProductos()">
                                <span id="producto-selected-text">Selecciona un producto</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="select-search-options" id="producto-options">
                                <input type="text" id="producto-search" placeholder="Buscar producto..."
                                       class="w-full p-3 border-b border-gray-200 focus:outline-none"
                                       oninput="filtrarProductos()">
                                <div id="producto-list">
                                    @foreach($productos as $producto)
                                        <div class="select-search-option"
                                             onclick="seleccionarProducto({{ $producto->id }}, '{{ $producto->descripcion }}')">
                                            {{ $producto->descripcion }}
                                            <span class="text-xs text-gray-500 ml-2">(ID: {{ $producto->id }})</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="producto_id" name="producto_id" required>
                        @error('producto_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Cantidad -->
                    <div>
                        <label for="cantidad" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-cubes mr-2 text-purple-primary"></i>Cantidad en Stock
                        </label>
                        <input type="number" name="cantidad" id="cantidad"
                               class="form-input w-full @error('cantidad') border-red-500 @enderror"
                               value="{{ old('cantidad') }}"
                               placeholder="Ingresa la cantidad en stock"
                               min="0"
                               required>
                        @error('cantidad')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Botones -->
                <div class="flex justify-end space-x-4 pt-6">
                    <a href="{{ route('stocks.index') }}" class="btn-secondary text-white font-semibold py-3 px-6 rounded-full flex items-center">
                        <i class="fas fa-times mr-2"></i> {{ __('Cancelar') }}
                    </a>
                    <button type="submit" class="btn-primary text-white font-semibold py-3 px-6 rounded-full flex items-center">
                        <i class="fas fa-save mr-2"></i> {{ __('Crear Stock') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let productosDisponibles = @json($productos);
    let isProductosOpen = false;

    function toggleProductos() {
        const options = document.getElementById('producto-options');
        if (isProductosOpen) {
            options.style.display = 'none';
        } else {
            options.style.display = 'block';
            document.getElementById('producto-search').focus();
        }
        isProductosOpen = !isProductosOpen;
    }

    function filtrarProductos() {
        const searchTerm = document.getElementById('producto-search').value.toLowerCase();
        const productoList = document.getElementById('producto-list');

        productoList.innerHTML = productosDisponibles
            .filter(producto => producto.descripcion.toLowerCase().includes(searchTerm))
            .map(producto => `
                <div class="select-search-option"
                     onclick="seleccionarProducto(${producto.id}, '${producto.descripcion.replace(/'/g, "\\'")}')">
                    ${producto.descripcion}
                    <span class="text-xs text-gray-500 ml-2">(ID: ${producto.id})</span>
                </div>
            `).join('');
    }

    function seleccionarProducto(id, descripcion) {
        document.getElementById('producto-selected-text').textContent = descripcion;
        document.getElementById('producto_id').value = id;
        document.getElementById('producto-options').style.display = 'none';
        isProductosOpen = false;

        // Limpiar mensaje de error si existe
        const errorElement = document.querySelector('[for="producto_id"] + p');
        if (errorElement) {
            errorElement.textContent = '';
        }
    }

    // Cerrar el dropdown al hacer clic fuera
    document.addEventListener('click', function(e) {
        if (!document.getElementById('producto-select').contains(e.target)) {
            document.getElementById('producto-options').style.display = 'none';
            isProductosOpen = false;
        }
    });

    // Validación antes de enviar el formulario
    document.querySelector('form').addEventListener('submit', function(e) {
        const productoId = document.getElementById('producto_id').value;
        const cantidad = document.getElementById('cantidad').value;

        if (!productoId) {
            e.preventDefault();
            alert('Por favor selecciona un producto');
            return false;
        }

        if (!cantidad || cantidad < 0) {
            e.preventDefault();
            alert('Por favor ingresa una cantidad válida');
            return false;
        }
    });
</script>
</body>
</html>
