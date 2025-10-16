<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MISS KANO - Registro</title>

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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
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
    </style>
</head>
<body>
<div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
    <div class="absolute -top-24 -left-24 w-80 h-80 bg-purple-300 rounded-full opacity-20"></div>
    <div class="absolute top-1/3 -right-16 w-64 h-64 bg-purple-secondary rounded-full opacity-30"></div>
    <div class="absolute bottom-0 left-1/4 w-72 h-72 bg-lilac rounded-full opacity-40"></div>
    <div class="absolute top-3/4 right-1/4 w-56 h-56 bg-purple-light rounded-full opacity-30"></div>
</div>

<div class="container max-w-lg mx-auto p-4 z-10">
    <div class="glass-effect p-8 floating">
         <div class="text-center mb-6">
            <div class="w-20 h-20 mx-auto rounded-full bg-white p-2 shadow-lg flex items-center justify-center mb-4">
                <img src="{{ asset('imagenes/miscano.jpg') }}" alt="Logo de MISS KANO" class="rounded-full shadow-md">
            </div>
            <h1 class="text-3xl font-bold logo-text">MISS KANO POS</h1>
            <p class="text-purple-secondary mt-2">Crear nueva cuenta</p>
        </div>

        <div class="card">
            <div class="card-header text-center py-4">
                <h2 class="text-xl font-semibold text-purple-primary">{{ __('Register') }}</h2>
            </div>

            <div class="card-body py-6">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="nom" class="block text-md font-medium text-purple-primary mb-2">Nombre</label>
                        <div class="col-md-6">
                            <input id="nom" type="text" class="form-control @error('nom') is-invalid @enderror" name="nom" value="{{ old('nom') }}" required autocomplete="nom" autofocus>

                            @error('nom')
                            <span class="invalid-feedback block text-red-600 text-sm mt-1" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="ap" class="block text-md font-medium text-purple-primary mb-2">Apellido Paterno</label>
                        <div class="col-md-6">
                            <input id="ap" type="text" class="form-control @error('ap') is-invalid @enderror" name="ap" value="{{ old('ap') }}" required autocomplete="ap">

                            @error('ap')
                            <span class="invalid-feedback block text-red-600 text-sm mt-1" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="am" class="block text-md font-medium text-purple-primary mb-2">Apellido Materno</label>
                        <div class="col-md-6">
                            <input id="am" type="text" class="form-control @error('am') is-invalid @enderror" name="am" value="{{ old('am') }}" required autocomplete="am">

                            @error('am')
                            <span class="invalid-feedback block text-red-600 text-sm mt-1" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="block text-md font-medium text-purple-primary mb-2">{{ __('Correo de registro') }}</label>

                        <div class="col-md-6">
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                            @error('email')
                            <span class="invalid-feedback block text-red-600 text-sm mt-1" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="block text-md font-medium text-purple-primary mb-2">{{ __('contraseña') }}</label>

                        <div class="col-md-6">
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                            @error('password')
                            <span class="invalid-feedback block text-red-600 text-sm mt-1" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="password-confirm" class="block text-md font-medium text-purple-primary mb-2">{{ __('Confirma la Contraseña') }}</label>

                        <div class="col-md-6">
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                        </div>
                    </div>

                    <div class="mb-0">
                        <div class="flex flex-col space-y-4">
                            <button type="submit" class="btn-primary text-white font-semibold py-3 px-4 rounded-full">
                                {{ __('Register') }}
                            </button>

                            <div class="text-center mt-4">
                                <a class="text-sm text-purple-secondary hover:text-purple-primary" href="{{ route('login') }}">
                                    ¿Ya tienes una cuenta? Inicia sesión aquí
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
