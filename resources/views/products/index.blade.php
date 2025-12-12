@extends('layouts.app')
@section('title', 'Products')
@section('content')
<div class="max-w-7xl mx-auto flex gap-8 mt-8">
    {{-- Sidebar Filter --}}
    <aside class="w-64 hidden md:block">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold text-lg mb-4">Bộ lọc</h3>
            <div class="mb-4">
                <span class="block text-gray-700 font-semibold mb-2">Danh mục</span>
                {{-- Loop Category Here --}}
                <ul>
                    <li><input type="radio" name="cat" checked> Tất cả</li>
                    <li><input type="radio" name="cat"> Giày</li>
                    <li><input type="radio" name="cat"> Thời trang nam</li>
                    <li><input type="radio" name="cat"> Thời trang nữ</li>
                    <li><input type="radio" name="cat"> phụ kiện</li>
                </ul>
            </div>
            <div class="mb-4">
                <span class="block text-gray-700 font-semibold mb-2">Mức giá</span>
                <input type="range" min="0" max="2000" value="2000" class="w-full" />
                <div class="flex justify-between text-xs text-gray-500">
                    <span>0đ</span>
                    <span>10.000.00đ</span>
                </div>
            </div>
            <button class="w-full mt-2 text-purple-600 underline">Xoá bộ lọc</button>
        </div>
    </aside>
    {{-- Product Grid --}}
    <section class="flex-1">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-2xl font-bold">Danh sách sản phẩm</h2>
                <div class="text-gray-500 text-sm">Hiển thị {{ $products->count() }} sản phẩm</div>
            </div>
            <div class="flex items-center gap-4">
                <form action="{{ route('products.index') }}" method="GET" class="flex items-center">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm..." class="border rounded-l px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">
                    <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded-r hover:bg-purple-700">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                <div class="flex items-center gap-2">
                    <button class="p-2 border rounded bg-gray-100"><i class="fas fa-th"></i></button>
                    <button class="p-2 border rounded"><i class="fas fa-list"></i></button>
                    <select class="ml-2 border rounded px-2 py-1">
                        <option>chức năng</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden relative group">
                <a href="{{ route('products.show', $product->slug) }}">
                    <img src="{{ $product->primaryImage->public_url ?? '/no-image.png' }}" alt="{{ $product->name }}" class="w-full h-48 object-cover" />
                    <div class="p-4">
                        <div class="font-bold text-lg mb-1">{{ $product->name }}</div>
                        <div class="flex items-center text-sm text-gray-500 mb-1">
                            <span class="mr-2">&#9733; {{ $product->rating ?? '4.5' }}</span>
                            ({{ $product->reviews_count ?? 0 }} đánh giá)
                        </div>
                        <div class="flex items-center">
                            <span class="text-purple-700 text-xl font-bold">
                                {{ number_format($product->min_price, decimals: 0, decimal_separator: ',', thousands_separator: '.') }}đ
                            </span>
                        </div>
                    </div>
                </a>
                <button class="absolute bottom-4 right-4 rounded-full bg-purple-600 text-white p-3 shadow-lg hover:bg-purple-700">
                    <i class="fas fa-shopping-cart"></i>
                </button>
            </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
