@extends('admin.layouts.app')
@section('title', 'Quản Lý Sản Phẩm')  {{-- Fix title rõ ràng hơn --}}
@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-gray-900">Quản Lý Sản Phẩm</h1>
    <a href="{{ route('admin.products.create') }}" class="inline-flex px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        Tạo sản phẩm mới
    </a>
</div>

{{-- Search/Filter Form --}}  {{-- Add action để submit đúng route --}}
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-col sm:flex-row gap-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm tên, brand, SKU..." 
               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        <select name="category_id" class="px-4 py-2 border border-gray-300 rounded-lg">
            <option value="">Tất cả danh mục</option>
            @if(isset($categories) && $categories->count() > 0)  {{-- An toàn: isset() + count --}}
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            @else
                <option disabled>Chưa có danh mục</option>
            @endif
        </select>
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Tìm kiếm</button>
        @if(request('search') || request('category_id'))  {{-- Link xóa filter --}}
            <a href="{{ route('admin.products.index') }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Xóa filter</a>
        @endif
    </form>
    <p class="text-sm text-gray-500 mt-2">Hiển thị {{ $products->total() ?? 0 }} sản phẩm</p>
</div>

{{-- Table --}}
<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hình chính</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tên & Brand</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Giá (Sale)</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock / SKU</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Danh mục</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($product->primaryImage)
                                <img src="{{ $product->primaryImage->public_url }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover rounded-lg">
@else
    <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center text-xs text-gray-500">No image</div>
@endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                            <div class="text-sm text-gray-500">{{ $product->brand ?? 'Không có' }} | {{ $product->slug }}</div>
                            @if($product->is_featured)
                                <span class="ml-2 inline-flex px-2 py-1 text-xs font-semibold bg-yellow-100 text-yellow-800 rounded-full">Nổi bật</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            <div class="font-semibold text-base">{{ $product->price_range }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $product->total_stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                Tổng: {{ $product->total_stock }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ optional($product->category)->name ?? 'Chưa phân loại' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $product->is_active ? 'Hoạt động' : 'Ẩn' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                            <a href="{{ route('admin.products.show', $product) }}" class="text-blue-600 hover:text-blue-900">Xem</a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-indigo-600 hover:text-indigo-900">Sửa</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Xóa sản phẩm và tất cả hình ảnh?')">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            {{ request('search') || request('category_id') ? 'Không tìm thấy sản phẩm' : 'Chưa có sản phẩm nào' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{-- Pagination --}}
    <div class="px-6 py-4 bg-gray-50">
        {{ $products->appends(request()->query())->links() }}  {{-- Giữ search params --}}
    </div>
</div>

{{-- Flash Messages --}}
@if(session('success'))
    <div class="mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
@endif
@endsection
