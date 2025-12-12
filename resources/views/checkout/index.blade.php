@extends('layouts.app')
@section('title', 'Thanh toán')
@section('content')

<div class="max-w-7xl mx-auto py-10 px-4">
    <h1 class="text-3xl font-bold mb-8">Thanh toán</h1>
@if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
            <strong class="font-bold">Có lỗi xảy ra:</strong>
            <ul class="list-disc list-inside mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
            <strong class="font-bold">Lỗi:</strong> {{ session('error') }}
        </div>
    @endif
    <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf

        {{-- Bên trái: Phương thức thanh toán & Địa chỉ --}}
        <div class="lg:col-span-2 space-y-8">
            
            {{-- Phương thức thanh toán --}}
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center text-green-600 mb-4">
                    <i class="fas fa-lock mr-2"></i>
                    <span class="font-semibold">Thanh toán bảo mật SSL</span>
                </div>

                <h3 class="font-bold text-lg mb-4">Phương thức thanh toán</h3>

                <div class="space-y-3">
                    <label class="flex items-center p-4 border rounded hover:border-purple-500 cursor-pointer">
                        <input type="radio" name="payment_method" value="credit_card" class="mr-3" checked>
                        <i class="far fa-credit-card mr-2"></i>
                        <span class="font-semibold">Thẻ tín dụng/Ghi nợ</span>
                    </label>

                    <label class="flex items-center p-4 border rounded hover:border-purple-500 cursor-pointer">
                        <input type="radio" name="payment_method" value="paypal" class="mr-3">
                        <i class="fab fa-paypal text-blue-600 mr-2"></i>
                        <span class="font-semibold">PayPal</span>
                    </label>
                </div>

                <div class="mt-6 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold mb-2">Tên chủ thẻ</label>
                        <input type="text" placeholder="Nguyễn Văn A" class="w-full border rounded px-4 py-2">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Số thẻ</label>
                        <input type="text" placeholder="1234 5678 9012 3456" class="w-full border rounded px-4 py-2">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold mb-2">Ngày hết hạn</label>
                            <input type="text" placeholder="MM/YY" class="w-full border rounded px-4 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold mb-2">CVV</label>
                            <input type="text" placeholder="123" class="w-full border rounded px-4 py-2">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Địa chỉ thanh toán --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold text-lg mb-4">Địa chỉ thanh toán</h3>

                <div class="space-y-4">
                    <input type="text" name="street_address" placeholder="Địa chỉ đường" required class="w-full border rounded px-4 py-2">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="city" placeholder="xã/phường" required class="border rounded px-4 py-2">
                        <input type="text" name="state" placeholder="Tỉnh/Thành" required class="border rounded px-4 py-2">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="zip_code" placeholder="Mã bưu điện" required class="border rounded px-4 py-2">
                        <select name="country" required class="border rounded px-4 py-2">
                            <option value="">Chọn quốc gia</option>
                            <option value="Vietnam" selected>Việt Nam</option>
                            <option value="USA">Hoa Kỳ</option>
                            <option value="UK">Anh</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Thông tin liên hệ</label>
                        <input type="text" name="customer_name" placeholder="Họ và tên" required class="w-full border rounded px-4 py-2 mb-2">
                        <input type="email" name="customer_email" placeholder="Email" required class="w-full border rounded px-4 py-2 mb-2">
                        <input type="text" name="customer_phone" placeholder="Số điện thoại" required class="w-full border rounded px-4 py-2">
                    </div>
                </div>
            </div>
        </div>

        {{-- Bên phải: Tóm tắt đơn hàng --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6 sticky top-4">
                <h3 class="font-bold text-xl mb-4">Tóm tắt đơn hàng</h3>

                <div class="space-y-3 mb-4">
                    @foreach($cart as $item)
                    <div class="flex gap-3">
                        <img src="{{ $item['image'] ?? '/no-image.png' }}" class="w-16 h-16 object-cover rounded">
                        <div class="flex-1">
                            <div class="font-semibold text-sm">{{ $item['name'] }}</div>
                            <div class="text-gray-500 text-xs">SL: {{ $item['quantity'] }}</div>
                        </div>
                        <div class="font-bold">{{ number_format($item['price'], 0, ',', '.') }}đ</div>
                    </div>
                    @endforeach
                </div>

                <hr class="my-4">

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span>Tạm tính</span>
                        <span class="font-semibold">{{ number_format($subtotal, 0, ',', '.') }}đ</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Phí vận chuyển</span>
                        <span class="font-semibold text-green-600">Miễn phí</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Thuế VAT</span>
                        <span class="font-semibold">{{ number_format($tax, 0, ',', '.') }}đ</span>
                    </div>
                </div>

                <hr class="my-4">

                <div class="flex justify-between text-lg font-bold mb-4">
                    <span>Tổng cộng</span>
                    <span class="text-purple-700">{{ number_format($total, 0, ',', '.') }}đ</span>
                </div>

                <div class="bg-green-50 border border-green-200 rounded p-3 mb-4 flex items-start text-sm text-green-700">
                    <i class="fas fa-check-circle mt-1 mr-2"></i>
                    <span>Thông tin thanh toán của bạn được bảo mật và mã hóa</span>
                </div>

                <button type="submit" class="w-full bg-purple-600 text-white py-3 rounded-lg font-bold hover:bg-purple-700 transition">
                    Thanh toán {{ number_format($total, 0, ',', '.') }}đ
                </button>
            </div>
        </div>
    </form>
</div>

@endsection
