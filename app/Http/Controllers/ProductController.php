<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::search($request->input('search') ?? '');

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->paginate(12);
        $products->load('primaryImage', 'category', 'variants');

        return view('products.index', compact('products'));
    }

    public function show($slug)
    {
        $product = Cache::remember("product_{$slug}", 3600, function () use ($slug) {
            return Product::with([
                'category',
                'images',
                'variants.variantAttributes.attribute',
                'variants.variantAttributes.attributeValue'
            ])->where('slug', $slug)->firstOrFail();
        });

        // Lấy tất cả attributes và values
        $attributes = [];
        foreach ($product->variants as $variant) {
            foreach ($variant->variantAttributes as $va) {
                $attrName = $va->attribute->name;
                $attrValue = $va->attributeValue->value;
                
                if (!isset($attributes[$attrName])) {
                    $attributes[$attrName] = [];
                }
                if (!in_array($attrValue, $attributes[$attrName])) {
                    $attributes[$attrName][] = $attrValue;
                }
            }
        }

        // THÊM PHẦN NÀY: Chuẩn bị dữ liệu variants cho JavaScript
        $variantsData = $product->variants->map(function($v) {
            $attrs = [];
            foreach ($v->variantAttributes as $va) {
                $attrs[$va->attribute->name] = $va->attributeValue->value;
            }
            
            return [
                'id' => $v->id,
                'price' => $v->price,
                'sale_price' => $v->sale_price,
                'stock' => $v->stock,
                'image_url' => $v->public_url ?? null,
                'attributes' => $attrs
            ];
        });

        return view('products.show', compact('product', 'attributes', 'variantsData'));
    }
    public function category($slug)
    {
        $page = request()->get('page', 1);
        
        $category = Cache::remember("category_{$slug}", 3600, function () use ($slug) {
            return Category::where('slug', $slug)->active()->firstOrFail();
        });

        $products = Cache::remember("category_{$slug}_products_page_{$page}", 3600, function () use ($category) {
            return $category->products()
                ->active()
                ->inStock()
                ->paginate(12);
        });

        return view('products.category', compact('category', 'products'));
    }
}
