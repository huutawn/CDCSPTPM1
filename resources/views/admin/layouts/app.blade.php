<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản Trị') - Cửa Hàng Điện Tử</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50">
    <div x-data="{ sidebarOpen: true }" class="min-h-screen flex">
        <!-- Sidebar -->
        <div x-show="sidebarOpen" x-transition class="w-64 bg-white shadow-lg border-r border-gray-200 flex flex-col">
            <div class="p-6 h-20 bg-gray-400 border-b border-gray-200">
                <h1 class="text-xl font-bold text-gray-800">Admin Dashboard</h1>
            </div>

            <nav class="flex-1 p-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 mb-2 rounded-lg transition-colors {{ request()->route()->getName() === 'admin.dashboard' ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-chart-line w-5 h-5"></i>
                    <span class="font-medium">Tổng quan</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-4 py-3 mb-2 rounded-lg transition-colors {{ strpos(request()->route()->getName(), 'admin.categories') !== false ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-tag w-5 h-5"></i>
                    <span class="font-medium">Danh mục</span>
                </a>

                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-3 mb-2 rounded-lg transition-colors {{ strpos(request()->route()->getName(), 'admin.products') !== false ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-box w-5 h-5"></i>
                    <span class="font-medium">Sản phẩm</span>
                </a>

                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-3 mb-2 rounded-lg transition-colors {{ strpos(request()->route()->getName(), 'admin.orders') !== false ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-shopping-cart w-5 h-5"></i>
                    <span class="font-medium">Đơn hàng</span>
                </a>

                <a href="{{ route('admin.revenue.index') }}" class="flex items-center gap-3 px-4 py-3 mb-2 rounded-lg transition-colors {{ strpos(request()->route()->getName(), 'admin.revenue') !== false ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-chart-bar w-5 h-5"></i>
                    <span class="font-medium">Doanh thu</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="px-6 py-4 flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="p-2 hover:bg-gray-100 rounded">
                        <i class="fas fa-bars w-6 h-6 text-gray-800"></i>
                    </button>
                    <h2 class="text-2xl font-semibold text-gray-800">@yield('title', 'Quản Trị')</h2>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 p-6 overflow-auto">
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg flex gap-2">
                        <i class="fas fa-check-circle flex-shrink-0 mt-0.5"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg flex gap-2">
                        <i class="fas fa-exclamation-circle flex-shrink-0 mt-0.5"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
