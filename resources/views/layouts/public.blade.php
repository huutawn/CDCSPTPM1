<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Shop') - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])  <!-- Tailwind Vite -->
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('products.index') }}" class="text-2xl font-bold text-blue-600">E-Shop</a>
            <div class="flex items-center space-x-4">
                <a href="{{ route('products.index') }}" class="text-gray-700">Sản phẩm</a>
                <a href="{{ route('cart.index') }}" class="relative">
                    Giỏ hàng
                    @if(session('cart') && session('cart')->count() > 0)
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center">
                            {{ session('cart')->sum('quantity') }}
                        </span>
                    @endif
                </a>
                <!-- Auth nếu có: Login/Register -->
            </div>
        </div>
    </nav>

    <main>@yield('content')</main>

    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">© 2025 E-Shop. All rights reserved.</div>
    </footer>
</body>
</html>
