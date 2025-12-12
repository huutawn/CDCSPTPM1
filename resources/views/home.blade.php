@extends('layouts.app')
@section('title', 'Trang chủ')
@section('content')

{{-- Hero section --}}
<div class="bg-gradient-to-r from-purple-700 via-purple-500 to-purple-400 py-12">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-10">
        <div class="flex-1">
            <h1 class="text-white font-bold text-5xl mb-6 leading-tight">
                Khám phá sản phẩm cao cấp
            </h1>
            <p class="text-purple-100 text-lg mb-8">Khám phá bộ sưu tập sản phẩm chất lượng cao từ các nhà bán uy tín trên toàn quốc.</p>
            <div class="flex gap-4">
                <a href="{{ route('products.index') }}" class="px-8 py-3 bg-white text-purple-700 font-semibold rounded-lg shadow hover:bg-purple-100">
                    Mua ngay
                </a>
            </div>
        </div>
        <div class="flex-1 flex justify-center">
            <img src="https://images.pexels.com/photos/5632402/pexels-photo-5632402.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Giỏ hàng cao cấp" class="w-96 rounded-lg shadow-xl">
        </div>
    </div>
</div>

{{-- Featured Products --}}
<div class="max-w-7xl mx-auto my-12 px-4">
    <div class="flex justify-between items-center mb-3">
        <div>
            <h2 class="text-2xl font-bold">Sản phẩm nổi bật</h2>
            <p class="text-gray-500">Lựa chọn nổi bật từ cửa hàng của chúng tôi</p>
        </div>
        <a href="{{ route('products.index') }}" class="text-purple-600 font-semibold hover:underline">Xem tất cả &rarr;</a>
    </div>
    <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 md:grid-cols-4">
        @foreach($featuredProducts as $product)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden relative group">
                @if($product->discount_percent)
                    <div class="bg-red-500 text-white text-xs px-2 py-1 rounded absolute left-2 top-2 z-10">-{{ $product->discount_percent }}%</div>
                @endif
                <a href="{{ route('products.show', $product->slug) }}">
                    <img src="{{ $product->primaryImage->public_url ?? '/no-image.png' }}" alt="{{ $product->name }}" class="w-full h-48 object-cover" />
                    <div class="p-4">
                        <div class="font-bold text-lg mb-1">{{ $product->name }}</div>
                        <div class="text-sm text-gray-500 mb-1">
                            &#9733; {{ $product->rating ?? '4.5' }} ({{ $product->reviews_count ?? 0 }} đánh giá)
                        </div>
                        <div class="flex items-center">
                            @if($product->min_variant_price)
                                <span class="text-purple-700 text-xl font-bold mr-2">{{ number_format($product->min_variant_price, 0, ',', '.') }}đ</span>
                                @if($product->max_variant_price != $product->min_variant_price)
                                    <span class="text-gray-500 text-sm">- {{ number_format($product->max_variant_price, 0, ',', '.') }}đ</span>
                                @endif
                            @else
                                <span class="text-purple-700 text-xl font-bold mr-2">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                            @endif
                        </div>
                    </div>
                </a>
                <button class="absolute bottom-4 right-4 rounded-full bg-purple-600 text-white p-3 shadow-lg hover:bg-purple-700">
                    <i class="fas fa-shopping-cart"></i>
                </button>
            </div>
        @endforeach
    </div>
</div>

{{-- New Arrivals --}}
<div class="max-w-7xl mx-auto my-12 px-4">
    <div class="flex justify-between items-center mb-3">
        <div>
            <h2 class="text-2xl font-bold">Hàng mới về</h2>
            <p class="text-gray-500">Các sản phẩm vừa cập nhật trong kho</p>
        </div>
        <a href="{{ route('products.index') }}" class="text-purple-600 font-semibold hover:underline">Xem tất cả &rarr;</a>
    </div>
    <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 md:grid-cols-4">
        @foreach($newArrivals as $product)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden relative group">
                @if($product->discount_percent)
                    <div class="bg-red-500 text-white text-xs px-2 py-1 rounded absolute left-2 top-2 z-10">-{{ $product->discount_percent }}%</div>
                @endif
                <a href="{{ route('products.show', $product->slug) }}">
                    <img src="{{ $product->primaryImage->public_url ?? '/no-image.png' }}" alt="{{ $product->name }}" class="w-full h-48 object-cover" />
                    <div class="p-4">
                        <div class="font-bold text-lg mb-1">{{ $product->name }}</div>
                        <div class="text-sm text-gray-500 mb-1">
                            &#9733; {{ $product->rating ?? '4.5' }} ({{ $product->reviews_count ?? 0 }} đánh giá)
                        </div>
                        <div class="flex items-center">
                            @if($product->min_variant_price)
                                <span class="text-purple-700 text-xl font-bold mr-2">{{ number_format($product->min_variant_price, 0, ',', '.') }}đ</span>
                                @if($product->max_variant_price != $product->min_variant_price)
                                    <span class="text-gray-500 text-sm">- {{ number_format($product->max_variant_price, 0, ',', '.') }}đ</span>
                                @endif
                            @else
                                <span class="text-purple-700 text-xl font-bold mr-2">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                            @endif
                        </div>
                    </div>
                </a>
                <button class="absolute bottom-4 right-4 rounded-full bg-purple-600 text-white p-3 shadow-lg hover:bg-purple-700">
                    <i class="fas fa-shopping-cart"></i>
                </button>
            </div>
        @endforeach
    </div>
</div>
@endsection
