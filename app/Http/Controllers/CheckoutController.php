<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống! Hãy thêm sản phẩm trước.');
        }

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $tax = $subtotal * 0.08;
        $shippingFee = 0;
        $total = $subtotal + $tax + $shippingFee;

        return view('checkout.index', compact('cart', 'subtotal', 'tax', 'shippingFee', 'total'));
    }

    // THÊM METHOD NÀY VÀO
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'street_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'payment_method' => 'required|in:credit_card,paypal',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Giỏ hàng trống!');
        }

        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $tax = $subtotal * 0.08;
        $shippingFee = 0;
        $total = $subtotal + $tax + $shippingFee;

        $order = null;
        try {
            DB::transaction(function () use ($request, $cart, $subtotal, $tax, $shippingFee, $total, &$order) {
                $shippingAddress = implode(', ', [
                    $request->street_address,
                    $request->city,
                    $request->state,
                    $request->zip_code,
                    $request->country
                ]);

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'customer_name' => $request->customer_name,
                    'customer_email' => $request->customer_email,
                    'customer_phone' => $request->customer_phone,
                    'shipping_address' => $shippingAddress,
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'shipping_fee' => $shippingFee,
                    'total' => $total,
                    'payment_method' => $request->payment_method,
                    'status' => 'pending',
                    'payment_status' => 'pending',
                ]);

                foreach ($cart as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'product_variant_id' => $item['variant_id'],
                        'variant_name' => $item['variant_name'] ?? null,
                        'product_name' => $item['name'],
                        'product_sku' => $item['sku'] ?? null,
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'subtotal' => $item['price'] * $item['quantity'],
                    ]);

                    $variant = ProductVariant::lockForUpdate()->find($item['variant_id']);
                    if (!$variant) {
                        throw new \Exception('Không tìm thấy sản phẩm');
                    }
                    if ($variant->stock < $item['quantity']) {
                        throw new \Exception('Sản phẩm ' . $item['name'] . ' hết hàng!');
                    }
                    $variant->decrement('stock', $item['quantity']);
                }
            });

            session()->forget('cart');

            return redirect()->route('checkout.success', $order)->with('success', 'Đặt hàng thành công!');
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi đặt hàng: ' . $e->getMessage());
        }
    }

    public function success(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        return view('checkout.success', compact('order'));
    }

    public function orders()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.product');
        return view('orders.show', compact('order'));
    }
}
