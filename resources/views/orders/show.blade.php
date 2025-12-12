@extends('layouts.app')
@section('title', 'Chi tiết đơn hàng')
@section('content')

<div class="max-w-4xl mx-auto py-10 px-4">
    <div class="mb-6">
        <a href="{{ route('orders.index') }}" class="text-purple-600 hover:underline">← Quay lại danh sách</a>
    </div>

    <h1 class="text-3xl font-bold mb-6">Chi tiết đơn hàng #{{ $order->order_number }}</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-bold mb-3">Thông tin khách hàng</h3>
            <div class="space-y-1 text-sm">
                <p><strong>Họ tên:</strong> {{ $order->customer_name }}</p>
                <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                <p><strong>SĐT:</strong> {{ $order->customer_phone }}</p>
                <p><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-bold mb-3">Trạng thái đơn hàng</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span>Trạng thái:</span>
                    <span class="font-bold">{{ ucfirst($order->status) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Thanh toán:</span>
                    <span class="font-bold">{{ $order->payment_method }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Ngày đặt:</span>
                    <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="font-bold mb-4">Sản phẩm</h3>
        <div class="space-y-3">
            @foreach($order->items as $item)
            <div class="flex justify-between items-center border-b pb-3">
                <div class="flex-1">
                    <p class="font-semibold">{{ $item->product_name }}</p>
                    @if($item->variant_name)
                    <p class="text-sm text-gray-500">{{ $item->variant_name }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-600">{{ number_format($item->price, 0, ',', '.') }}đ x {{ $item->quantity }}</p>
                    <p class="font-bold">{{ number_format($item->subtotal, 0, ',', '.') }}đ</p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4 space-y-2 text-right">
            <div class="flex justify-between">
                <span>Tạm tính:</span>
                <span>{{ number_format($order->subtotal, 0, ',', '.') }}đ</span>
            </div>
            <div class="flex justify-between">
                <span>Thuế:</span>
                <span>{{ number_format($order->tax, 0, ',', '.') }}đ</span>
            </div>
            <div class="flex justify-between">
                <span>Phí ship:</span>
                <span>{{ number_format($order->shipping_fee, 0, ',', '.') }}đ</span>
            </div>
            <div class="flex justify-between text-xl font-bold text-purple-700 border-t pt-2">
                <span>Tổng:</span>
                <span>{{ number_format($order->total, 0, ',', '.') }}đ</span>
            </div>
        </div>
    </div>
</div>

@endsection
