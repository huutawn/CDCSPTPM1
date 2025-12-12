@extends('layouts.app')
@section('title', 'Giỏ hàng')
@section('content')
<div class="max-w-7xl mx-auto py-10 px-6 lg:px-8">
    <h1 class="text-3xl font-bold mb-8">Giỏ hàng</h1>
    
    @if(session('cart') && count(session('cart')) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-4">
            @php $total = 0; @endphp
            @foreach(session('cart') as $variantId => $item)
            @php $linePrice = $item['price'] * $item['quantity']; $total += $linePrice; @endphp
            <div class="bg-white rounded-lg flex p-4 shadow">
                <img src="{{ $item['image'] ?? '/no-image.png' }}" alt="{{ $item['name'] }}" class="w-28 h-28 object-cover rounded mr-6">
                <div class="flex-1">
                    <h2 class="font-semibold text-lg">{{ $item['name'] }}</h2>
                    <p class="text-gray-600 mt-1">{{ Str::limit($item['variant_name'], 100) }}</p>
                    <div class="flex items-center space-x-4 mt-4">
                        <div class="flex items-center border rounded w-30">
                            <button onclick="decreaseQty({{ $variantId }})" class="px-3 py-1 bg-gray-200 rounded-l">-</button>
                            <input type="number" id="qty-{{ $variantId }}" value="{{ $item['quantity'] }}" min="1" max="{{ $item['stock'] }}" class="w-full border-0 text-center" onchange="updateQty({{ $variantId }})" />
                            <button onclick="increaseQty({{ $variantId }})" class="px-3 py-1 bg-gray-200 rounded-r">+</button>
                        </div>
                        <form method="POST" action="{{ route('cart.remove', $variantId) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Xóa</button>
                        </form>
                    </div>
                </div>
                <div class="text-right font-semibold text-purple-700 text-lg">
                    {{ number_format($linePrice, 0, ',', '.') }} đ
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="bg-white rounded-lg p-6 shadow h-fit">
            <h2 class="font-semibold text-xl mb-4">Tổng đơn hàng</h2>
            <div class="flex justify-between mb-2">
                <span>Tạm tính</span>
                <span class="font-semibold text-purple-700">{{ number_format($total, 0, ',', '.') }} đ</span>
            </div>
            <div class="flex justify-between mb-2">
                <span>Phí vận chuyển</span>
                <span class="font-semibold">Miễn phí</span>
            </div>
            <div class="flex justify-between mb-6">
                <span>Thuế (VAT)</span>
                <span class="font-semibold text-purple-700">{{ number_format(round($total * 0.08), 0, ',', '.') }} đ</span>
            </div>
            <div class="border-t border-gray-200 pt-4 flex justify-between font-bold text-lg">
                <span>Tổng cộng</span>
                <span class="text-purple-700">{{ number_format(round($total * 1.08), 0, ',', '.') }} đ</span>
            </div>
            <a href="{{ route('checkout.index') }}" class="mt-6 block bg-purple-600 text-white text-center py-3 rounded hover:bg-purple-700 font-semibold">Tiến hành thanh toán</a>
            <a href="{{ route('products.index') }}" class="mt-3 block text-center text-gray-600 underline">Tiếp tục mua hàng</a>
        </div>
    </div>

    @else
    <p class="text-center text-gray-500">Giỏ hàng của bạn đang trống.</p>
    @endif
</div>

<script>
function increaseQty(id) {
    let input = document.getElementById('qty-' + id);
    let max = parseInt(input.max);
    let val = parseInt(input.value);
    if(val < max) input.value = val + 1;
    // Bạn có thể tự thêm AJAX cập nhật qty lên server ở đây
}

function decreaseQty(id) {
    let input = document.getElementById('qty-' + id);
    let val = parseInt(input.value);
    if(val > 1) input.value = val - 1;
    // Bạn có thể tự thêm AJAX cập nhật qty lên server ở đây
}

function updateQty(id) {
    let input = document.getElementById('qty-' + id);
    let val = parseInt(input.value);
    let max = parseInt(input.max);
    if(val < 1) input.value = 1;
    if(val > max) input.value = max;
    // Bạn có thể tự thêm AJAX cập nhật qty lên server ở đây
}
</script>

@endsection
