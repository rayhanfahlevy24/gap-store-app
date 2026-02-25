<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GAP Store')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Icon (Favicon) -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><path fill='%23ff2d20' d='M12 2c5.52 0 10 4.48 10 10s-4.48 10-10 10S2 17.52 2 12 6.48 2 12 2m0 2c-4.42 0-8 3.58-8 8s3.58 8 8 8 8-3.58 8-8-3.58-8-8-8m3 4h-2v4h-2v-4h-2v4h-1v2h1v2h2v-2h2v2h2v-2h1v-2h-1v-4z'/></svg>" type="image/svg+xml">


    <!-- Hide elements with x-cloak until Alpine loads -->
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>
<body class="antialiased bg-white m-0 p-0">

    <nav class="w-full flex items-center justify-between px-8 py-4 bg-white shadow-sm">

    @php
        $active = 'text-[#01119B] underline underline-offset-4';
        $inactive = 'text-gray-700 hover:text-[#01119B]';
    @endphp

    <!-- Logo kiri -->
    <div class="flex-shrink-0">
        <img src="{{ asset('gap-logo.png') }}" alt="GAP Logo" class="h-10">
    </div>

    <!-- Nav links tengah -->
    <div class="flex items-center space-x-8 font-medium">
        <a href="{{ route('home') }}" 
        class="{{ request()->routeIs('home') ? $active : $inactive }}">
            Home
        </a>

        <a href="{{ route('products.index') }}" 
            class="{{ request()->routeIs('products.*') ? $active : $inactive }}">
                Products
        </a>

    </div>

    <!-- Logout kanan -->
    <div class="flex-shrink-0">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm font-semibold">
                Logout
            </button>
        </form>
    </div>

</nav>

    @yield('content')

    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-6xl mx-auto grid md:grid-cols-4 gap-8 px-6">
            <div>
                <h3 class="font-semibold mb-3">GAP Store</h3>
                <p class="text-sm text-gray-400">Your premium e-commerce destination.</p>
            </div>

            <div>
                <h3 class="font-semibold mb-3">Shop</h3>
                <a href="{{ route('products.index') }}" class="block text-sm text-gray-400 hover:text-white">All Products</a>
                <a href="#" class="block text-sm text-gray-400 hover:text-white">My Cart</a>
            </div>

            <div>
                <h3 class="font-semibold mb-3">Admin</h3>
                <a href="#" class="block text-sm text-gray-400 hover:text-white">Dashboard</a>
            </div>

            <div>
                <h3 class="font-semibold mb-3">Support</h3>
                <p class="text-sm text-gray-400">contact@gap.com</p>
            </div>
        </div>

        <div class="text-center text-sm text-gray-400 mt-10">
            &copy; 2026 GAP Store. All rights reserved.
        </div>
    </footer>

    <!-- Alpine.js - load immediately to ensure event handlers work -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
