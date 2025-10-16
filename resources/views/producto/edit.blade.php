<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MISS KANO - Editar Producto</title>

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

        .btn-warning {
            background: linear-gradient(135deg, #F59E0B 0%, #FBBF24 100%);
            transition: all 0.3s ease;
            border: none;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%);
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

        .current-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
            border: 2px solid #D8BFD8;
            margin-top: 10px;
        }

        .image-preview {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
            border: 2px dashed #8A4FFF;
            margin-top: 10px;
            display: none;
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
    <div class="w-12 h-12 rounded-full bg-white p-1 shadow-lg flex items-center justify-center mr-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-primary" viewBox="0 0 20 20" fill="currentColor">
            <img src="{{ asset('imagenes/miscano.jpg') }}" alt="Logo de MISS KANO" class="rounded-full shadow-md">
        </svg>
    </div>
    <span class="text-xl font-bold logo-text">MISS KANO POS</span>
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
    <div class="max-w-3xl mx-auto">
        <div class="glass-effect p-8 floating">
            <div class="card">
                <div class="card-header text-center py-4">
                    <h2 class="text-2xl font-semibold text-purple-primary">{{ __('Actualizar') }} Producto</h2>
                    <p class="text-purple-secondary mt-2">Editando: {{ $producto->descripcion }}</p>
                </div>

                <div class="card-body py-6">
                    <form method="POST" action="{{ route('productos.update', $producto->id) }}" role="form" enctype="multipart/form-data" id="productForm">
                        {{ method_field('PATCH') }}
                        @csrf

                        <div class="space-y-6">
                            <!-- Campo Descripción -->
                            <div>
                                <label for="descripcion" class="form-label">Descripción</label>
                                <input id="descripcion" type="text" class="form-control @error('descripcion') is-invalid @enderror"
                                       name="descripcion" value="{{ old('descripcion', $producto->descripcion) }}" required
                                       autocomplete="descripcion" autofocus placeholder="Ingrese la descripción del producto">

                                @error('descripcion')
                                <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                @enderror
                            </div>

                            <!-- Campo Precio Compra -->
                            <div>
                                <label for="precio_compra" class="form-label">Precio Compra</label>
                                <input id="precio_compra" type="number" step="0.01" class="form-control @error('precio_compra') is-invalid @enderror"
                                       name="precio_compra" value="{{ old('precio_compra', $producto->precio_compra) }}" required
                                       autocomplete="precio_compra" placeholder="0.00">

                                @error('precio_compra')
                                <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                @enderror
                            </div>

                            <!-- Campo Margen -->
                            <div>
                                <label for="margen" class="form-label">Margen (%)</label>
                                <input id="margen" type="number" step="0.01" class="form-control @error('margen') is-invalid @enderror"
                                       name="margen" value="{{ old('margen', $producto->margen) }}" required
                                       autocomplete="margen" placeholder="0.00">

                                @error('margen')
                                <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                @enderror
                            </div>

                            <!-- Campo Empresa ID -->
                            <div>
                                <label for="empresa_id" class="form-label">Empresa</label>
                                <select id="empresa_id" name="empresa_id" class="form-control @error('empresa_id') is-invalid @enderror" required>
                                    <option value="">Seleccione una empresa</option>
                                    @foreach($empresas as $empresa)
                                        <option value="{{ $empresa->id }}" {{ old('empresa_id', $producto->empresa_id) == $empresa->id ? 'selected' : '' }}>
                                            {{ $empresa->nombre }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('empresa_id')
                                <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                @enderror
                            </div>



                            <!-- Precio de Venta Calculado -->
                            <div>
                                <label for="precio_venta" class="form-label">Precio de Venta (Calculado)</label>
                                <input id="precio_venta" type="text" class="form-control bg-gray-100" readonly
                                       value="${{ number_format($producto->precio_compra * (1 + $producto->margen / 100), 2) }}">
                                <small class="text-purple-secondary">Este campo se calcula automáticamente basado en el precio de compra y el margen</small>
                            </div>

                            <!-- Información de auditoría -->
{{--                            <div class="bg-purple-50 rounded-lg p-4 mt-6">--}}
{{--                                <h4 class="font-semibold text-purple-primary mb-2">Información del Producto</h4>--}}
{{--                                <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">--}}
{{--                                    <div>--}}
{{--                                        <span class="font-medium">Creado:</span>--}}
{{--                                        {{ $producto->created_at->format('d/m/Y H:i') }}--}}
{{--                                    </div>--}}
{{--                                    <div>--}}
{{--                                        <span class="font-medium">Última actualización:</span>--}}
{{--                                        {{ $producto->updated_at->format('d/m/Y H:i') }}--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}

                            <div class="flex space-x-4 pt-6">
                                <button type="submit" class="btn-primary text-white font-semibold py-3 px-6 rounded-full flex items-center">
                                    <i class="fas fa-save mr-2"></i> {{ __('Actualiar ') }}
                                </button>
                                <a href="{{ route('productos.index') }}" class="btn-secondary text-white font-semibold py-3 px-6 rounded-full flex items-center">
                                    <i class="fas fa-arrow-left mr-2"></i> {{ __('Volver') }}
                                </a>
{{--                                <a href="{{ route('productos.show', $producto->id) }}" class="btn-warning text-white font-semibold py-3 px-6 rounded-full flex items-center">--}}
{{--                                    <i class="fas fa-eye mr-2"></i> {{ __('View Product') }}--}}
{{--                                </a>--}}

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Cálculo automático del precio de venta
    document.addEventListener('DOMContentLoaded', function() {
        const precioCompraInput = document.getElementById('precio_compra');
        const margenInput = document.getElementById('margen');
        const precioVentaInput = document.getElementById('precio_venta');

        function calcularPrecioVenta() {
            const precioCompra = parseFloat(precioCompraInput.value) || 0;
            const margen = parseFloat(margenInput.value) || 0;

            if (precioCompra > 0 && margen > 0) {
                const precioVenta = precioCompra * (1 + margen / 100);
                precioVentaInput.value = '$' + precioVenta.toFixed(2);
            } else {
                precioVentaInput.value = '';
            }
        }

        precioCompraInput.addEventListener('input', calcularPrecioVenta);
        margenInput.addEventListener('input', calcularPrecioVenta);

        // Vista previa de imagen
        window.previewImage = function(event) {
            const input = event.target;
            const preview = document.getElementById('imagePreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.innerHTML = '<p class="text-sm text-purple-secondary mb-2">Vista previa de nueva imagen:</p>' +
                        '<img src="' + e.target.result + '" class="max-w-full h-auto rounded-lg">';
                    preview.style.display = 'block';
                }

                reader.readAsDataURL(input.files[0]);
            }
        };
    });
</script>
</body>
</html>
