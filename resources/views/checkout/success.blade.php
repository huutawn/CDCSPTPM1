@extends('layouts.app')
@section('title', 'Đặt hàng thành công')
@section('content')

<div class="max-w-3xl mx-auto py-16 px-4 text-center">
    <div class="bg-green-50 rounded-lg p-8 mb-6">
        <i class="fas fa-check-circle text-green-500 text-6xl mb-4"></i>
        <h1 class="text-3xl font-bold text-green-700 mb-2">Đặt hàng thành công!</h1>
        <p class="text-gray-600">Cảm ơn bạn đã mua hàng. Đơn hàng của bạn đang được xử lý.</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="font-bold text-xl mb-4">Thông tin đơn hàng</h2>
        <div class="text-left space-y-2">
            <div class="flex justify-between">
                <span class="text-gray-600">Mã đơn hàng:</span>
                <span class="font-bold">{{ $order->order_number }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Tổng tiền:</span>
                <span class="font-bold text-purple-700">{{ number_format($order->total, 0, ',', '.') }}đ</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Trạng thái:</span>
                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded text-sm">{{ $order->status }}</span>
            </div>
        </div>
    </div>

    <div class="flex gap-4 justify-center">
        <a href="{{ route('orders.show', $order) }}" class="bg-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-purple-700">
            Xem chi tiết đơn hàng
        </a>
        <a href="{{ route('home') }}" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300">
            Tiếp tục mua sắm
        </a>
    </div>
</div>

@endsection
