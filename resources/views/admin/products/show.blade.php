@extends('admin.layouts.app')

@section('title', 'Chi Tiết Sản Phẩm')

@section('content')
<div class="max-w-6xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    {{-- Header --}}
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $product->name }}</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $product->brand ?? 'Không có thương hiệu' }} | {{ $product->category->name }}</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.products.edit', $product) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Chỉnh sửa
            </a>
            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('Xóa sản phẩm và tất cả dữ liệu liên quan?')" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Xóa
                </button>
            </form>
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                Quay lại
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left: Images --}}
        <div class="lg:col-span-1">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Hình Ảnh</h2>
                
                @if($product->images->count() > 0)
                    <div class="space-y-4">
                        @foreach($product->images as $image)
                            <div class="relative">
                                <img src="{{ $image->public_url }}" alt="{{ $product->name }}" class="w-full h-64 object-cover rounded-lg border-2 border-gray-300">
                                @if($image->is_primary)
                                    <div class="absolute top-2 left-2 bg-blue-500 text-white text-xs px-2 py-1 rounded">Ảnh chính</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex items-center justify-center h-64 bg-gray-100 rounded-lg">
                        <p class="text-gray-500">Chưa có ảnh</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right: Info --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Basic Info --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Thông Tin Cơ Bản</h2>
                
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tên sản phẩm</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Slug</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->slug }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Danh mục</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->category->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Thương hiệu</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->brand ?? 'Không có' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Trạng thái</dt>
                        <dd class="mt-1">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $product->is_active ? 'Hoạt động' : 'Ẩn' }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Nổi bật</dt>
                        <dd class="mt-1">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $product->is_featured ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $product->is_featured ? 'Có' : 'Không' }}
                            </span>
                        </dd>
                    </div>
                </dl>

                @if($product->description)
                    <div class="mt-6">
                        <dt class="text-sm font-medium text-gray-500 mb-2">Mô tả</dt>
                        <dd class="text-sm text-gray-900 leading-relaxed">{{ $product->description }}</dd>
                    </div>
                @endif

                @if($product->specifications)
                    <div class="mt-6">
                        <dt class="text-sm font-medium text-gray-500 mb-2">Thông số kỹ thuật</dt>
                        <dd class="text-sm text-gray-900 leading-relaxed whitespace-pre-line">{{ $product->specifications }}</dd>
                    </div>
                @endif
            </div>

            {{-- Variants --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Biến Thể ({{ $product->variants->count() }})</h2>
                
                @if($product->variants->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ảnh</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Biến thể</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">SKU</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Giá</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tồn kho</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($product->variants as $variant)
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @if($variant->image_path)
                                                <img src="{{ $variant->public_url }}" alt="{{ $variant->display_name }}" class="w-12 h-12 object-cover rounded">
                                            @else
                                                <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-500">N/A</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="text-sm font-medium text-gray-900">{{ $variant->display_name }}</div>
                                            <div class="text-xs text-gray-500">
                                                @foreach($variant->variantAttributes as $va)
                                                    {{ $va->attribute->name }}: {{ $va->attributeValue->value }}
                                                    @if(!$loop->last) | @endif
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $variant->sku }}</td>
                                        <td class="px-4 py-3">
                                            <div class="text-sm font-semibold text-gray-900">{{ number_format($variant->price, 0, ',', '.') }}đ</div>
                                            @if($variant->sale_price)
                                                <div class="text-xs text-gray-500 line-through">{{ number_format($variant->sale_price, 0, ',', '.') }}đ</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $variant->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $variant->stock }} còn
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $variant->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                {{ $variant->is_active ? 'Hoạt động' : 'Ẩn' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-sm text-gray-500">Chưa có biến thể nào</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
