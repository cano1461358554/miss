<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MISS KANO - Productos</title>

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

        .precio-venta-cell {
            transition: all 0.3s ease;
        }

        .precio-venta-updated {
            background-color: rgba(34, 197, 94, 0.2);
            animation: highlight 1s ease;
        }

        @keyframes highlight {
            0% { background-color: rgba(34, 197, 94, 0.2); }
            100% { background-color: transparent; }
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
{{--<div class="absolute top-6 left-6 z-20 flex items-center">--}}
{{--    <div class="w-12 h-12 rounded-full bg-white p-1 shadow-lg flex items-center justify-center mr-3">--}}
{{--        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-primary" viewBox="0 0 20 20" fill="currentColor">--}}
{{--            <img src="{{ asset('imagenes/miscano.jpg') }}" alt="Logo de MISS KANO" class="rounded-full shadow-md">--}}
{{--        </svg>--}}
{{--    </div>--}}
{{--    <span class="text-xl font-bold logo-text">MISS KANO POS</span>--}}
{{--</div>--}}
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
        <div class="glass-effect p-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold logo-text">{{ __('Productos') }}</h1>
                <div class="flex space-x-3">
                    <!-- Botón para ir a la tabla de stock -->
                    <a href="{{ route('stocks.index') }}" class="btn-primary text-white font-semibold py-2 px-4 rounded-full flex items-center">
                        <i class="fas fa-boxes mr-2"></i> Gestionar Stock
                    </a>
                    <a href="{{ route('productos.create') }}" class="btn-primary text-white font-semibold py-2 px-4 rounded-full flex items-center">
                        <i class="fas fa-plus mr-2"></i> {{ __('Nuevo Producto') }}
                    </a>
                </div>
            </div>

            <!-- Barra de búsqueda -->
            <div class="search-container">
                <input type="text" id="search-input" placeholder="Buscar productos..." class="w-full p-3 rounded-full border border-purple-200 focus:outline-none focus:ring-2 focus:ring-purple-primary search-input">
                <i class="fas fa-search search-icon"></i>
            </div>

            <!-- Mensaje de éxito -->
            @if ($message = Session::get('success'))
                <div class="alert-success rounded-lg p-4 mb-6 text-green-800" role="alert">
                    <p>{{ $message }}</p>
                </div>
            @endif

            <div class="table-purple rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                        <tr>
{{--                            <th class="px-6 py-4 text-left text-sm font-semibold">No</th>--}}
                            <th class="px-6 py-4 text-left text-sm font-semibold">Descripción</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Precio Compra</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Margen</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Precio Venta</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Acciones</th>
                        </tr>
                        </thead>
                        <tbody id="productos-table-body" class="divide-y divide-gray-200">
                        @foreach ($productos as $producto)
                            <tr class="hover:bg-lilac/30 transition-all duration-300" data-id="{{ $producto->id }}">
{{--                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ ++$i }}</td>--}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $producto->descripcion }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${{ number_format($producto->precio_compra, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $producto->margen }}%</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-semibold precio-venta-cell" id="precio-venta-{{ $producto->id }}">
                                    <!-- El precio de venta se cargará dinámicamente desde localStorage -->
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
{{--                                        <a href="{{ route('productos.show', $producto->id) }}" class="btn-primary text-white py-1 px-3 rounded-full text-xs flex items-center">--}}
{{--                                            <i class="fas fa-eye mr-1"></i> {{ __('Show') }}--}}
{{--                                        </a>--}}
                                        <a href="{{ route('productos.edit', $producto->id) }}" class="btn-success text-white py-1 px-3 rounded-full text-xs flex items-center">
                                            <i class="fas fa-edit mr-1"></i> {{ __('Editar') }}
                                        </a>
                                        <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger text-white py-1 px-3 rounded-full text-xs flex items-center" onclick="return confirm('¿Estás seguro de que quieres eliminar este producto?')">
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

            <div class="mt-6">
                {!! $productos->withQueryString()->links() !!}
            </div>
        </div>
    </div>
</div>

<script>
    // Clase para gestionar solo los precios de venta en el frontend
    class PrecioVentaManager {
        constructor() {
            this.preciosVenta = JSON.parse(localStorage.getItem('precios_venta')) || {};
            this.init();
        }

        init() {
            this.cargarPreciosVentaEnTabla();
            this.verificarActualizacionDesdeEdicion();
        }

        // Calcular precio de venta
        calcularPrecioVenta(precioCompra, margen) {
            return precioCompra + (precioCompra * (margen / 100));
        }

        // Guardar precio de venta en localStorage
        guardarPrecioVenta(productoId, precioCompra, margen) {
            const precioVenta = this.calcularPrecioVenta(precioCompra, margen);
            this.preciosVenta[productoId] = precioVenta;
            localStorage.setItem('precios_venta', JSON.stringify(this.preciosVenta));
            return precioVenta;
        }

        // Obtener precio de venta desde localStorage
        obtenerPrecioVenta(productoId) {
            return this.preciosVenta[productoId] || null;
        }

        // Verificar si venimos de una edición y actualizar
        verificarActualizacionDesdeEdicion() {
            // Verificar si hay datos de actualización en la sesión (pasados desde PHP)
            @if(session('precio_venta_actualizado'))
            const actualizacion = @json(session('precio_venta_actualizado'));
            this.actualizarPrecioVentaDesdeBackend(actualizacion.producto_id, actualizacion.precio_venta);
            @endif
        }

        // Actualizar desde datos del backend
        actualizarPrecioVentaDesdeBackend(productoId, precioVenta) {
            this.preciosVenta[productoId] = precioVenta;
            localStorage.setItem('precios_venta', JSON.stringify(this.preciosVenta));

            const celdaPrecioVenta = document.getElementById(`precio-venta-${productoId}`);
            if (celdaPrecioVenta) {
                celdaPrecioVenta.textContent = `$${precioVenta.toFixed(2)}`;
                celdaPrecioVenta.classList.add('precio-venta-updated');
                setTimeout(() => {
                    celdaPrecioVenta.classList.remove('precio-venta-updated');
                }, 1000);
            }
        }

        // Cargar precios de venta en la tabla
        cargarPreciosVentaEnTabla() {
            const filasProductos = document.querySelectorAll('#productos-table-body tr[data-id]');

            filasProductos.forEach(fila => {
                const productoId = fila.getAttribute('data-id');
                const precioVenta = this.obtenerPrecioVenta(productoId);
                const celdaPrecioVenta = fila.querySelector('.precio-venta-cell');

                if (precioVenta) {
                    celdaPrecioVenta.textContent = `$${precioVenta.toFixed(2)}`;
                } else {
                    // Si no existe en localStorage, calcularlo basado en los datos de la base de datos
                    const precioCompra = parseFloat(fila.cells[1].textContent.replace('$', '').replace(',', ''));
                    const margen = parseFloat(fila.cells[2].textContent.replace('%', ''));

                    if (!isNaN(precioCompra) && !isNaN(margen)) {
                        const nuevoPrecioVenta = this.calcularPrecioVenta(precioCompra, margen);
                        this.guardarPrecioVenta(productoId, precioCompra, margen);
                        celdaPrecioVenta.textContent = `$${nuevoPrecioVenta.toFixed(2)}`;
                    } else {
                        celdaPrecioVenta.textContent = 'N/A';
                    }
                }
            });
        }
    }

    // Inicializar cuando el DOM esté listo
    document.addEventListener('DOMContentLoaded', () => {
        new PrecioVentaManager();

        // Búsqueda en el frontend
        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const filas = document.querySelectorAll('#productos-table-body tr');

                filas.forEach(fila => {
                    const descripcion = fila.cells[0].textContent.toLowerCase(); // Cambiado a cells[0]
                    if (descripcion.includes(searchTerm)) {
                        fila.style.display = '';
                    } else {
                        fila.style.display = 'none';
                    }
                });
            });
        }
    });
</script>
{{--<script>--}}
{{--    // Clase para gestionar solo los precios de venta en el frontend--}}
{{--    class PrecioVentaManager {--}}
{{--        constructor() {--}}
{{--            this.preciosVenta = JSON.parse(localStorage.getItem('precios_venta')) || {};--}}
{{--            this.init();--}}
{{--        }--}}

{{--        init() {--}}
{{--            this.cargarPreciosVentaEnTabla();--}}
{{--            this.setupEventListeners();--}}
{{--        }--}}

{{--        // Calcular precio de venta--}}
{{--        calcularPrecioVenta(precioCompra, margen) {--}}
{{--            return precioCompra + (precioCompra * (margen / 100));--}}
{{--        }--}}

{{--        // Guardar precio de venta en localStorage--}}
{{--        guardarPrecioVenta(productoId, precioCompra, margen) {--}}
{{--            const precioVenta = this.calcularPrecioVenta(precioCompra, margen);--}}
{{--            this.preciosVenta[productoId] = precioVenta;--}}
{{--            localStorage.setItem('precios_venta', JSON.stringify(this.preciosVenta));--}}
{{--            return precioVenta;--}}
{{--        }--}}

{{--        // Obtener precio de venta desde localStorage--}}
{{--        obtenerPrecioVenta(productoId) {--}}
{{--            return this.preciosVenta[productoId] || null;--}}
{{--        }--}}

{{--        // Eliminar precio de venta--}}
{{--        eliminarPrecioVenta(productoId) {--}}
{{--            delete this.preciosVenta[productoId];--}}
{{--            localStorage.setItem('precios_venta', JSON.stringify(this.preciosVenta));--}}
{{--        }--}}

{{--        // Cargar precios de venta en la tabla--}}
{{--        cargarPreciosVentaEnTabla() {--}}
{{--            const filasProductos = document.querySelectorAll('#productos-table-body tr[data-id]');--}}

{{--            filasProductos.forEach(fila => {--}}
{{--                const productoId = fila.getAttribute('data-id');--}}
{{--                const precioVenta = this.obtenerPrecioVenta(productoId);--}}
{{--                const celdaPrecioVenta = fila.querySelector('.precio-venta-cell');--}}

{{--                if (precioVenta) {--}}
{{--                    celdaPrecioVenta.textContent = `$${precioVenta.toFixed(2)}`;--}}
{{--                } else {--}}
{{--                    // Si no existe en localStorage, calcularlo basado en los datos de la base de datos--}}
{{--                    const precioCompra = parseFloat(fila.cells[2].textContent.replace('$', ''));--}}
{{--                    const margen = parseFloat(fila.cells[3].textContent.replace('%', ''));--}}

{{--                    if (!isNaN(precioCompra) && !isNaN(margen)) {--}}
{{--                        const nuevoPrecioVenta = this.calcularPrecioVenta(precioCompra, margen);--}}
{{--                        this.guardarPrecioVenta(productoId, precioCompra, margen);--}}
{{--                        celdaPrecioVenta.textContent = `$${nuevoPrecioVenta.toFixed(2)}`;--}}
{{--                    } else {--}}
{{--                        celdaPrecioVenta.textContent = 'N/A';--}}
{{--                    }--}}
{{--                }--}}
{{--            });--}}
{{--        }--}}

{{--        // Actualizar precio de venta en la tabla para un producto específico--}}
{{--        actualizarPrecioVentaEnTabla(productoId, precioCompra, margen) {--}}
{{--            const precioVenta = this.guardarPrecioVenta(productoId, precioCompra, margen);--}}
{{--            const celdaPrecioVenta = document.getElementById(`precio-venta-${productoId}`);--}}

{{--            if (celdaPrecioVenta) {--}}
{{--                celdaPrecioVenta.textContent = `$${precioVenta.toFixed(2)}`;--}}
{{--                // Efecto visual de actualización--}}
{{--                celdaPrecioVenta.classList.add('precio-venta-updated');--}}
{{--                setTimeout(() => {--}}
{{--                    celdaPrecioVenta.classList.remove('precio-venta-updated');--}}
{{--                }, 1000);--}}
{{--            }--}}
{{--        }--}}

{{--        // Configurar event listeners para formularios de edición--}}
{{--        setupEventListeners() {--}}
{{--            // Escuchar cuando se envía un formulario de edición (si existe)--}}
{{--            document.addEventListener('submit', (e) => {--}}
{{--                if (e.target.closest('form') && e.target.querySelector('input[name="_method"][value="PUT"]')) {--}}
{{--                    // Es un formulario de edición, actualizar el precio de venta--}}
{{--                    setTimeout(() => {--}}
{{--                        this.cargarPreciosVentaEnTabla();--}}
{{--                    }, 500);--}}
{{--                }--}}
{{--            });--}}

{{--            // También podrías agregar un listener para cuando se carga la página después de una edición--}}
{{--            if (performance.navigation.type === 1) { // Navegación por recarga--}}
{{--                this.cargarPreciosVentaEnTabla();--}}
{{--            }--}}
{{--        }--}}
{{--    }--}}

{{--    // Inicializar cuando el DOM esté listo--}}
{{--    document.addEventListener('DOMContentLoaded', () => {--}}
{{--        new PrecioVentaManager();--}}
{{--    });--}}

{{--    // Función para actualizar el precio de venta cuando se edita un producto--}}
{{--    function actualizarPrecioVentaDesdeModal(productoId, precioCompra, margen) {--}}
{{--        const precioVentaManager = new PrecioVentaManager();--}}
{{--        precioVentaManager.actualizarPrecioVentaEnTabla(productoId, precioCompra, margen);--}}
{{--    }--}}

{{--    // Si tienes un modal de edición en esta página, puedes agregar esta función--}}
{{--    document.addEventListener('DOMContentLoaded', function() {--}}
{{--        // Aplicar estilos personalizados a la paginación--}}
{{--        const paginationLinks = document.querySelectorAll('.pagination a');--}}
{{--        paginationLinks.forEach(link => {--}}
{{--            link.classList.add('page-link');--}}
{{--            link.parentElement.classList.add('page-item');--}}
{{--        });--}}

{{--        // Búsqueda en el frontend--}}
{{--        const searchInput = document.getElementById('search-input');--}}
{{--        if (searchInput) {--}}
{{--            searchInput.addEventListener('input', function() {--}}
{{--                const searchTerm = this.value.toLowerCase();--}}
{{--                const filas = document.querySelectorAll('#productos-table-body tr');--}}

{{--                filas.forEach(fila => {--}}
{{--                    const descripcion = fila.cells[1].textContent.toLowerCase();--}}
{{--                    if (descripcion.includes(searchTerm)) {--}}
{{--                        fila.style.display = '';--}}
{{--                    } else {--}}
{{--                        fila.style.display = 'none';--}}
{{--                    }--}}
{{--                });--}}
{{--            });--}}
{{--        }--}}
{{--    });--}}
{{--</script>--}}
</body>
</html>
