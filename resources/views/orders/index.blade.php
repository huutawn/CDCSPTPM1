@extends('layouts.app')
@section('title', 'Đơn hàng của tôi')
@section('content')

<div class="max-w-7xl mx-auto py-10 px-4">
    <h1 class="text-3xl font-bold mb-6">Đơn hàng của tôi</h1>

    @if($orders->isEmpty())
    <div class="bg-gray-50 rounded-lg p-8 text-center">
        <i class="fas fa-shopping-bag text-gray-400 text-6xl mb-4"></i>
        <p class="text-gray-600 mb-4">Bạn chưa có đơn hàng nào.</p>
        <a href="{{ route('products.index') }}" class="text-purple-600 font-semibold hover:underline">Bắt đầu mua sắm</a>
    </div>
    @else
    <div class="space-y-4">
        @foreach($orders as $order)
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="font-bold text-lg">{{ $order->order_number }}</h3>
                    <p class="text-gray-500 text-sm">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <span class="px-3 py-1 rounded text-sm font-semibold
                    @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                    @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                    @elseif($order->status == 'delivered') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800 @endif">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <div class="space-y-2 mb-4">
                @foreach($order->items->take(3) as $item)
                <div class="flex gap-3 text-sm">
                    <span class="text-gray-600">{{ $item->product_name }}</span>
                    <span class="text-gray-400">x{{ $item->quantity }}</span>
                    <span class="font-semibold">{{ number_format($item->price, 0, ',', '.') }}đ</span>
                </div>
                @endforeach
                @if($order->items->count() > 3)
                <p class="text-gray-500 text-sm">và {{ $order->items->count() - 3 }} sản phẩm khác</p>
                @endif
            </div>

            <div class="flex justify-between items-center border-t pt-4">
                <div class="text-lg font-bold text-purple-700">{{ number_format($order->total, 0, ',', '.') }}đ</div>
                <a href="{{ route('orders.show', $order) }}" class="text-purple-600 font-semibold hover:underline">Xem chi tiết</a>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
    @endif
</div>

@endsection
