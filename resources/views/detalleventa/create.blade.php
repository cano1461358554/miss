<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MISS KANO - Crear Detalle de Venta</title>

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

        .form-control {
            border: 1px solid #D8BFD8;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s;
            width: 100%;
        }

        .form-control:focus {
            border-color: #8A4FFF;
            box-shadow: 0 0 0 3px rgba(138, 79, 255, 0.2);
            outline: none;
        }

        .form-label {
            color: #6A0DAD;
            font-weight: 500;
            margin-bottom: 8px;
            display: block;
        }

        .card-header {
            border-bottom: 1px solid #D8BFD8;
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0px); }
        }

        .is-invalid {
            border-color: #EF4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
        }

        .invalid-feedback {
            color: #EF4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .calculation-card {
            background: linear-gradient(135deg, #F0F8FF 0%, #E6E6FA 100%);
            border: 2px dashed #8A4FFF;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
        }

        .amount-display {
            font-size: 1.5rem;
            font-weight: bold;
            color: #6A0DAD;
            text-align: center;
            padding: 10px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            margin-top: 10px;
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

        <a href="{{ route('detalleventa.index') }}" class="text-purple-primary hover:text-purple-secondary text-sm font-semibold transition-colors">
            Detalle Ventas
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
    <div class="max-w-3xl mx-auto">
        <div class="glass-effect p-8 floating">
            <div class="card">
                <div class="card-header text-center py-4">
                    <h2 class="text-2xl font-semibold text-purple-primary">{{ __('Create') }} Detalle de Venta</h2>
                    <p class="text-purple-secondary mt-2">Agregar nuevo item a una venta</p>
                </div>

                <div class="card-body py-6">
                    <form method="POST" action="{{ route('detalleventa.store') }}" role="form" enctype="multipart/form-data" id="detalleVentaForm">
                        @csrf

                        <div class="space-y-6">
                            <!-- Campo Venta ID -->
                            <div>
                                <label for="venta_id" class="form-label">Venta ID</label>
                                <select id="venta_id" name="venta_id" class="form-control @error('venta_id') is-invalid @enderror" required>
                                    <option value="">Seleccione una venta</option>
                                    @foreach($ventas as $venta)
                                        <option value="{{ $venta->id }}" {{ old('venta_id') == $venta->id ? 'selected' : '' }}>
                                            Venta #{{ $venta->id }} - {{ $venta->fecha_venta ?? 'Sin fecha' }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('venta_id')
                                <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                @enderror
                            </div>

                            <!-- Campo Producto ID -->
                            <div>
                                <label for="producto_id" class="form-label">Producto</label>
                                <select id="producto_id" name="producto_id" class="form-control @error('producto_id') is-invalid @enderror" required>
                                    <option value="">Seleccione un producto</option>
                                    @foreach($productos as $producto)
                                        <option value="{{ $producto->id }}" data-precio="{{ $producto->precio_venta ?? $producto->precio_compra * (1 + $producto->margen / 100) }}" {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                                            {{ $producto->descripcion }} - ${{ number_format($producto->precio_venta ?? $producto->precio_compra * (1 + $producto->margen / 100), 2) }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('producto_id')
                                <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                @enderror
                            </div>

                            <!-- Campo Cantidad -->
                            <div>
                                <label for="cantidad" class="form-label">Cantidad</label>
                                <input id="cantidad" type="number" min="1" step="1" class="form-control @error('cantidad') is-invalid @enderror"
                                       name="cantidad" value="{{ old('cantidad', 1) }}" required autocomplete="cantidad" placeholder="Ingrese la cantidad">

                                @error('cantidad')
                                <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                @enderror
                            </div>

                            <!-- Campo Precio Unitario -->
                            <div>
                                <label for="precio_unitario" class="form-label">Precio Unitario</label>
                                <input id="precio_unitario" type="number" step="0.01" class="form-control @error('precio_unitario') is-invalid @enderror"
                                       name="precio_unitario" value="{{ old('precio_unitario') }}" required autocomplete="precio_unitario" placeholder="0.00" readonly>

                                @error('precio_unitario')
                                <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                @enderror
                            </div>

                            <!-- Cálculo del Subtotal -->
                            <div class="calculation-card">
                                <h4 class="font-semibold text-purple-primary mb-3 text-center">Cálculo del Subtotal</h4>
                                <div class="grid grid-cols-3 gap-4 text-center mb-4">
                                    <div>
                                        <div class="text-sm text-gray-600">Cantidad</div>
                                        <div id="display-cantidad" class="font-bold text-purple-primary">1</div>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-600">Precio Unitario</div>
                                        <div id="display-precio" class="font-bold text-purple-primary">$0.00</div>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-600">Subtotal</div>
                                        <div id="display-subtotal" class="font-bold text-green-600">$0.00</div>
                                    </div>
                                </div>
                                <div class="amount-display">
                                    Total: <span id="total-display">$0.00</span>
                                </div>
                            </div>

                            <!-- Campo Subtotal (hidden) -->
                            <input type="hidden" id="subtotal" name="subtotal" value="{{ old('subtotal') }}">

                            <div class="flex space-x-4 pt-4">
                                <button type="submit" class="btn-primary text-white font-semibold py-3 px-6 rounded-full flex items-center">
                                    <i class="fas fa-save mr-2"></i> {{ __('Create Detalle Venta') }}
                                </button>
                                <a href="{{ route('detalleventa.index') }}" class="btn-secondary text-white font-semibold py-3 px-6 rounded-full flex items-center">
                                    <i class="fas fa-arrow-left mr-2"></i> {{ __('Back to List') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productoSelect = document.getElementById('producto_id');
        const cantidadInput = document.getElementById('cantidad');
        const precioUnitarioInput = document.getElementById('precio_unitario');
        const subtotalHidden = document.getElementById('subtotal');

        // Elementos de display
        const displayCantidad = document.getElementById('display-cantidad');
        const displayPrecio = document.getElementById('display-precio');
        const displaySubtotal = document.getElementById('display-subtotal');
        const totalDisplay = document.getElementById('total-display');

        function calcularSubtotal() {
            const cantidad = parseInt(cantidadInput.value) || 0;
            const precioUnitario = parseFloat(precioUnitarioInput.value) || 0;
            const subtotal = cantidad * precioUnitario;

            // Actualizar displays
            displayCantidad.textContent = cantidad;
            displayPrecio.textContent = `$${precioUnitario.toFixed(2)}`;
            displaySubtotal.textContent = `$${subtotal.toFixed(2)}`;
            totalDisplay.textContent = `$${subtotal.toFixed(2)}`;

            // Actualizar campo hidden
            subtotalHidden.value = subtotal.toFixed(2);
        }

        // Cuando se selecciona un producto
        productoSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const precio = selectedOption.getAttribute('data-precio');

            if (precio) {
                precioUnitarioInput.value = parseFloat(precio).toFixed(2);
                calcularSubtotal();
            }
        });

        // Cuando cambia la cantidad
        cantidadInput.addEventListener('input', function() {
            if (this.value < 1) this.value = 1;
            calcularSubtotal();
        });

        // Cuando cambia el precio unitario (aunque sea readonly, por si acaso)
        precioUnitarioInput.addEventListener('input', calcularSubtotal);

        // Calcular subtotal inicial
        calcularSubtotal();

        // Validación del formulario
        document.getElementById('detalleVentaForm').addEventListener('submit', function(e) {
            const productoId = productoSelect.value;
            const ventaId = document.getElementById('venta_id').value;

            if (!productoId || !ventaId) {
                e.preventDefault();
                alert('Por favor complete todos los campos requeridos');
            }
        });

        // Efecto de carga inicial
        const formElements = document.querySelectorAll('.form-control');
        formElements.forEach((element, index) => {
            element.style.animationDelay = `${index * 0.1}s`;
            element.classList.add('animate__animated', 'animate__fadeInUp');
        });
    });
</script>

<!-- Animate.css para animaciones -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</body>
</html>
