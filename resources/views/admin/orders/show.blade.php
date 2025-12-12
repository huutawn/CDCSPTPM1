@extends('admin.layouts.app')
@section('title', 'Chi tiết đơn hàng')
@section('content')

<div class="container mx-auto px-4 py-6">
    <div class="mb-6">
        <a href="{{ route('admin.orders.index') }}" class="text-purple-600 hover:underline">← Quay lại</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-2xl font-bold">Đơn hàng #{{ $order->order_number }}</h1>
                <p class="text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>

            <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}">
                @csrf
                @method('PATCH')
                <div class="flex gap-2">
                    <select name="status" class="border rounded px-3 py-2">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Đã gửi</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Đã giao</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                    </select>
                    <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Cập nhật</button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <h3 class="font-bold mb-2">Thông tin khách hàng</h3>
                <p>{{ $order->customer_name }}</p>
                <p class="text-sm text-gray-600">{{ $order->customer_email }}</p>
                <p class="text-sm text-gray-600">{{ $order->customer_phone }}</p>
            </div>
            <div>
                <h3 class="font-bold mb-2">Địa chỉ giao hàng</h3>
                <p class="text-sm">{{ $order->shipping_address }}</p>
            </div>
        </div>

        <h3 class="font-bold mb-3">Sản phẩm</h3>
        <table class="w-full mb-4">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Sản phẩm</th>
                    <th class="px-4 py-2 text-right">Số lượng</th>
                    <th class="px-4 py-2 text-right">Đơn giá</th>
                    <th class="px-4 py-2 text-right">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr class="border-b">
                    <td class="px-4 py-2">
                        {{ $item->product_name }}
                        @if($item->variant_name)
                        <span class="text-sm text-gray-500">({{ $item->variant_name }})</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 text-right">{{ $item->quantity }}</td>
                    <td class="px-4 py-2 text-right">{{ number_format($item->price, 0, ',', '.') }}đ</td>
                    <td class="px-4 py-2 text-right">{{ number_format($item->subtotal, 0, ',', '.') }}đ</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-right space-y-1">
            <p>Tạm tính: {{ number_format($order->subtotal, 0, ',', '.') }}đ</p>
            <p>Thuế: {{ number_format($order->tax, 0, ',', '.') }}đ</p>
            <p>Phí ship: {{ number_format($order->shipping_fee, 0, ',', '.') }}đ</p>
            <p class="text-xl font-bold text-purple-700">Tổng: {{ number_format($order->total, 0, ',', '.') }}đ</p>
        </div>
    </div>
</div>

@endsection
