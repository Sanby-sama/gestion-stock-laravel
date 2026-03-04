<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Gestion Stock</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
<div class="min-h-screen bg-gray-100">

    <!-- NAVIGATION -->
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">

                <div class="flex space-x-6">

                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600">
                        Dashboard
                    </a>

                    <a href="{{ route('produits.index') }}" class="text-gray-700 hover:text-blue-600">
                        Produits
                    </a>

                    <a href="{{ route('fournisseurs.index') }}" class="text-gray-700 hover:text-blue-600">
                        Fournisseurs
                    </a>

                    <a href="{{ route('approvisionnements.index') }}" class="text-gray-700 hover:text-blue-600">
                        Approvisionnements
                    </a>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('audits.index') }}" class="text-red-600 font-semibold">
                                Audit
                            </a>
                        @endif
                    @endauth

                </div>

                <!-- User Info -->
                <div>
                    @auth
                        <span class="text-gray-600 mr-3">
                            {{ auth()->user()->name }}
                        </span>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-red-500 hover:underline">
                                Déconnexion
                            </button>
                        </form>
                    @endauth
                </div>

            </div>
        </div>
    </nav>

    <!-- Page Heading -->
    @isset($header)
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endisset

    <!-- Page Content -->
    <main class="py-6">
        {{ $slot }}
    </main>

</div>
</body>
</html>