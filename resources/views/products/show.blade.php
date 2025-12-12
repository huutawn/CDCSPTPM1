@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="max-w-6xl mx-auto py-10 flex flex-col md:flex-row gap-10">
    {{-- Images --}}
    <div class="flex-1">
        <img src="{{ $product->primaryImage->public_url ?? '/no-image.png' }}" alt="{{ $product->name }}" class="w-full rounded-xl shadow mb-4" id="mainImage">
        <div class="flex gap-3">
            @foreach($product->images as $img)
                <img src="{{ $img->public_url }}" class="w-20 h-20 object-cover rounded border cursor-pointer hover:border-purple-600" onclick="document.getElementById('mainImage').src='{{ $img->public_url }}'" />
            @endforeach
        </div>
    </div>

    {{-- Info --}}
    <div class="flex-1">
        <h1 class="text-3xl font-bold mb-2">{{ $product->name }}</h1>
        <div class="flex items-center mb-3">
            <div class="text-yellow-400 mr-2">&#9733; {{ $product->rating ?? '4.8' }}</div>
            <span class="text-gray-500 text-sm">({{ $product->reviews_count ?? 0 }} reviews)</span>
        </div>
        <div class="flex items-center mb-2">
            <span class="text-purple-700 text-3xl font-bold mr-4" id="displayPrice">{{ number_format($product->variants->first()->price ?? 0, 0, ',', '.') }}đ</span>
            <span class="text-gray-400 line-through mr-2 hidden" id="oldPrice"></span>
        </div>
        <div class="mb-4 text-gray-700">{{ $product->description }}</div>

        {{-- Form chọn variant và thêm vào giỏ --}}
        <form method="POST" action="{{ route('cart.add', $product) }}">
            @csrf
            <input type="hidden" name="variant_id" id="selectedVariantId">

            {{-- Hiển thị attributes dạng button --}}
            @foreach($attributes as $attrName => $values)
            <div class="mb-6">
                <span class="font-semibold block mb-2">{{ $attrName }}</span>
                <div class="flex gap-2 flex-wrap">
                    @foreach($values as $value)
                    <button 
                        type="button"
                        class="px-4 py-2 border rounded hover:border-purple-500 attribute-btn transition" 
                        data-attribute="{{ $attrName }}" 
                        data-value="{{ $value }}"
                        onclick="selectAttribute('{{ $attrName }}', '{{ $value }}', this)">
                        {{ $value }}
                    </button>
                    @endforeach
                </div>
            </div>
            @endforeach

            {{-- Quantity --}}
            <div class="flex items-center mb-4">
                <label class="mr-2 font-semibold">Số lượng</label>
                <button type="button" onclick="decreaseQty()" class="bg-gray-200 px-3 py-1 rounded">-</button>
                <input type="number" name="quantity" id="quantity" class="mx-2 w-16 border rounded text-center" value="1" min="1" max="99">
                <button type="button" onclick="increaseQty()" class="bg-gray-200 px-3 py-1 rounded">+</button>
                <span class="ml-3 text-gray-500" id="stockDisplay"></span>
            </div>

            {{-- Add to Cart --}}
            <button type="submit" id="addToCartBtn" class="bg-purple-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-purple-700 w-full text-lg flex items-center justify-center disabled:bg-gray-400" disabled>
                <i class="fas fa-shopping-cart mr-2"></i>Thêm vào giỏ hàng
            </button>
        </form>
    </div>
</div>
<script>
// Dữ liệu variants từ backend
const variants = @json($variantsData);

let selectedAttributes = {};

function selectAttribute(attrName, value, btn) {
    // Remove active từ các button cùng nhóm
    const siblings = btn.parentElement.querySelectorAll('.attribute-btn');
    siblings.forEach(s => {
        s.classList.remove('border-purple-500', 'bg-purple-50', 'font-semibold');
    });
    
    // Add active cho button được chọn
    btn.classList.add('border-purple-500', 'bg-purple-50', 'font-semibold');
    
    // Lưu lựa chọn
    selectedAttributes[attrName] = value;
    
    // Tìm variant phù hợp
    updateVariantInfo();
}

function updateVariantInfo() {
    // Tìm variant khớp với tất cả attributes đã chọn
    const matchedVariant = variants.find(variant => {
        return Object.keys(selectedAttributes).every(attrName => {
            return variant.attributes[attrName] === selectedAttributes[attrName];
        });
    });

    if (matchedVariant) {
        // Cập nhật giá
        document.getElementById('displayPrice').textContent = new Intl.NumberFormat('vi-VN').format(matchedVariant.price) + 'đ';
        
        // Hiển thị giá cũ nếu có
        const oldPriceEl = document.getElementById('oldPrice');
        if (matchedVariant.sale_price) {
            oldPriceEl.textContent = new Intl.NumberFormat('vi-VN').format(matchedVariant.sale_price) + 'đ';
            oldPriceEl.classList.remove('hidden');
        } else {
            oldPriceEl.classList.add('hidden');
        }
        
        // Cập nhật stock
        document.getElementById('stockDisplay').textContent = `Còn ${matchedVariant.stock} sản phẩm`;
        document.getElementById('quantity').max = matchedVariant.stock;
        
        // Cập nhật ảnh nếu có
        if (matchedVariant.image_url) {
            document.getElementById('mainImage').src = matchedVariant.image_url;
        }
        
        // Lưu variant ID để submit
        document.getElementById('selectedVariantId').value = matchedVariant.id;
        
        // Enable nút Add to Cart
        document.getElementById('addToCartBtn').disabled = false;
    } else {
        // Không tìm thấy variant phù hợp
        document.getElementById('addToCartBtn').disabled = true;
        document.getElementById('stockDisplay').textContent = '';
    }
}

function increaseQty() {
    const qtyInput = document.getElementById('quantity');
    const max = parseInt(qtyInput.max);
    if (parseInt(qtyInput.value) < max) {
        qtyInput.value = parseInt(qtyInput.value) + 1;
    }
}

function decreaseQty() {
    const qtyInput = document.getElementById('quantity');
    if (parseInt(qtyInput.value) > 1) {
        qtyInput.value = parseInt(qtyInput.value) - 1;
    }
}
</script>

@endsection
