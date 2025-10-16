<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MISS KANO - POS</title>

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
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(106, 13, 173, 0.2);
        }

        .btn-primary {
            background: linear-gradient(135deg, #6A0DAD 0%, #8A4FFF 100%);
            transition: all 0.3s ease;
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

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="text-gray-800 flex items-center justify-center min-h-screen">
<div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
    <div class="absolute -top-24 -left-24 w-80 h-80 bg-purple-300 rounded-full opacity-20"></div>
    <div class="absolute top-1/3 -right-16 w-64 h-64 bg-purple-secondary rounded-full opacity-30"></div>
    <div class="absolute bottom-0 left-1/4 w-72 h-72 bg-lilac rounded-full opacity-40"></div>
</div>

<div class="relative w-full max-w-4xl mx-auto p-6 lg:p-8 z-10">
    <header class="absolute top-8 left-8 right-8 z-10">
        @if (Route::has('login'))
            <nav class="flex justify-between items-center text-sm">
                <span class="text-xl font-bold logo-text">MISS KANO</span>
                <div class="flex items-center gap-4">
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="inline-block px-4 py-2 text-sm text-purple-primary font-semibold transition-colors duration-300 rounded-lg border border-purple-primary hover:bg-purple-primary hover:text-white"
                        >
                            Dashboard
                        </a>
                    @else
                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-block px-4 py-2 text-sm text-purple-primary font-semibold transition-colors duration-300 rounded-lg border border-purple-primary hover:bg-purple-primary hover:text-white"
                            >
                                Registrarse
                            </a>
                        @endif
                    @endauth
                </div>
            </nav>
        @endif
    </header>

    <main class="w-full flex items-center justify-center min-h-screen">
        <div class="glass-effect flex flex-col items-center text-center p-12 rounded-3xl max-w-lg w-full floating">
            <div class="mb-6 pulse">
                <div class="w-32 h-32 mx-auto rounded-full bg-white p-2 shadow-lg flex items-center justify-center">
                    <div class="mb-4">
                        <img src="{{ asset('imagenes/miscano.jpg') }}" alt="Logo de MISS KANO" class="rounded-full shadow-md">
                    </div>
                </div>
            </div>

            <h1 class="text-4xl lg:text-5xl font-bold logo-text mb-2">
                MISS KANO
            </h1>


            <a href="{{ route('login') }}" class="w-full lg:w-auto inline-block px-10 py-4 btn-primary text-white font-semibold rounded-full shadow-lg">
                Entrar al Sistema
            </a>
        </div>
    </main>
</div>
</body>
</html>
