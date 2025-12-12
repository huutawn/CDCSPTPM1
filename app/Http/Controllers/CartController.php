<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductVariant;

class CartController extends Controller
{
    // Hiển thị trang hoặc modal giỏ hàng
    public function index(Request $request)
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // Thêm sản phẩm vào giỏ
    public function add(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variant = ProductVariant::findOrFail($request->variant_id);
        $cart = session()->get('cart', []);

        if(isset($cart[$variant->id])) {
            $cart[$variant->id]['quantity'] += $request->quantity;
        } else {
            $cart[$variant->id] = [
                'product_id' => $variant->product_id,
                'variant_id' => $variant->id,
                'name' => $variant->product->name,
                'variant_name' => $variant->display_name,
                'price' => $variant->price,
                'quantity' => $request->quantity,
                'image' => $variant->image_path ? $variant->public_url : ($variant->product->primaryImage->public_url ?? null),
                'stock' => $variant->stock,
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Thêm vào giỏ hàng thành công!');
    }

    // Cập nhật số lượng giỏ hàng
    public function update(Request $request)
    {
        $cart = session()->get('cart', []);
        $quantities = $request->input('quantity', []);

        foreach ($quantities as $variantId => $qty) {
            if(isset($cart[$variantId])) {
                $cart[$variantId]['quantity'] = max(1, intval($qty));
            }
        }
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Cập nhật giỏ hàng thành công!');
    }

    // Xóa sản phẩm trong giỏ
    public function remove(Request $request, $variantId)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$variantId])) {
            unset($cart[$variantId]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Xóa sản phẩm khỏi giỏ thành công!');
    }

    // Xóa toàn bộ giỏ hàng
    public function clear()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Đã xóa tất cả sản phẩm trong giỏ!');
    }
}

