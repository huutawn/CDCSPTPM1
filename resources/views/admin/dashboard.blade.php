@extends('admin.layouts.app')

@section('title', 'Tổng Quan')

@section('content')
<div class="space-y-6">
    <!-- Stats Grid - Responsive như React, dùng data từ controller -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        <!-- Total Products -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Tổng sản phẩm</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_products'] ?? 0 }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-cube w-8 h-8 text-blue-600"></i>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Tổng đơn hàng</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_orders'] ?? 0 }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-shopping-cart w-8 h-8 text-green-600"></i>
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Tổng khách hàng</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_customers'] ?? 0 }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-lg">
                    <i class="fas fa-users w-8 h-8 text-purple-600"></i>
                </div>
            </div>
        </div>

        <!-- Total Categories -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Danh mục</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_categories'] ?? 0 }}</p>
                </div>
                <div class="bg-indigo-100 p-3 rounded-lg">
                    <i class="fas fa-tag w-8 h-8 text-indigo-600"></i>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Doanh thu</p>
                    <p class="text-2xl font-bold text-gray-800 mt-2">
                        {{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}đ
                    </p>
                </div>
                <div class="bg-orange-100 p-3 rounded-lg">
                    <i class="fas fa-chart-line w-8 h-8 text-orange-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Orders Badge (Optional - Thêm từ stats) -->
    @if(($stats['pending_orders'] ?? 0) > 0)
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Đơn hàng chờ xử lý</p>
                <p class="text-lg font-bold text-yellow-600">{{ $stats['pending_orders'] ?? 0 }}</p>
            </div>
            <div class="bg-yellow-100 p-2 rounded-lg">
                <i class="fas fa-clock w-5 h-5 text-yellow-600"></i>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Orders Table - Giống React: Lấy 5 từ recent_orders, use user relation -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Đơn hàng gần đây</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mã đơn</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Khách hàng</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tổng tiền</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ngày tạo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @if(empty($recent_orders) || $recent_orders->count() === 0)
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                Chưa có đơn hàng nào
                            </td>
                        </tr>
                    @else
                        @foreach($recent_orders->take(5) as $order)  {{-- Lấy 5 như React --}}
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $order->order_number ?? $order->id ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $order->user->name ?? $order->user->email ?? 'Khách hàng' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ number_format($order->total ?? 0, 0, ',', '.') }}đ
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
        @switch(strtolower($order->status ?? ''))
            @case('pending') bg-yellow-100 text-yellow-800 @break
            @case('processing') bg-blue-100 text-blue-800 @break
            @case('shipped') bg-orange-100 text-orange-800 @break  {{-- Thêm shipped --}}
            @case('delivered') bg-green-100 text-green-800 @break  {{-- Thay completed --}}
            @case('cancelled') bg-red-100 text-red-800 @break
            @default bg-gray-100 text-gray-800
        @endswitch">
        @switch(strtolower($order->status ?? ''))
            @case('pending') Chờ xử lý @break
            @case('processing') Đang xử lý @break
            @case('shipped') Đã giao @break  {{-- Thêm label shipped --}}
            @case('delivered') Đã hoàn thành @break  {{-- Label delivered --}}
            @case('cancelled') Đã hủy @break
            @default {{ ucfirst($order->status ?? 'Unknown') }}
        @endswitch
    </span>
</td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
