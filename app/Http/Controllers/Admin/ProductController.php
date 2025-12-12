<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\ProductVariant;
use App\Models\ProductVariantAttribute;
use App\Models\AttributeValue;   
class ProductController extends Controller
{
    public function index()
    {
        // Giữ nguyên từ trước (list products với variants count)
        $products = Product::with(['category', 'images', 'variants'])
            ->latest()
            ->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        // Load data cho form: categories active, attributes (cho dropdown variants section)
        $categories = Category::where('is_active', true)->orderBy('name')->get();

         // For free-form (tự nhập), pass empty array
    $attributes = [];
    
    return view('admin.products.create', compact('categories', 'attributes'));
    }

    public function store(Request $request)
{
    // Validation (base + variants)
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:products,slug',
        'category_id' => 'required|exists:categories,id',
        'description' => 'nullable|string',
        'specifications' => 'nullable|string',
        'brand' => 'nullable|string|max:255',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        
        // Parent images
        'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        
        // Variants array validation
        'variants' => 'required|array|min:1', // At least 1 variant
        'variants.*.sku' => 'required|string|max:255|unique:product_variants,sku',
        'variants.*.price' => 'required|numeric|min:0',
        'variants.*.sale_price' => 'nullable|numeric|min:0|lt:variants.*.price', // Sale < price
        'variants.*.stock' => 'required|integer|min:0',
        'variants.*.image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        
        // Variant attributes (free-form)
        'variants.*.attributes' => 'required|array|min:1', // Each variant must have attributes
        'variants.*.attributes.*.name' => 'required|string|max:255',
        'variants.*.attributes.*.value' => 'required|string|max:255',
    ], [
        'variants.required' => 'Vui lòng tạo ít nhất 1 biến thể sản phẩm.',
        'variants.*.sku.unique' => 'SKU :input đã tồn tại. Vui lòng chọn SKU khác.',
        'variants.*.price.required' => 'Giá bán là bắt buộc cho mỗi biến thể.',
        'variants.*.sale_price.lt' => 'Giá sale phải nhỏ hơn giá bán.',
        'variants.*.stock.required' => 'Tồn kho là bắt buộc cho mỗi biến thể.',
        'variants.*.attributes.required' => 'Mỗi biến thể phải có ít nhất 1 thuộc tính.',
    ]);

    try {
        DB::transaction(function () use ($request, $validated) {
            // 1. Create product parent (no price/stock - in variants)
            $product = Product::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'description' => $request->description,
                'specifications' => $request->specifications,
                'brand' => $request->brand,
                'is_active' => $request->has('is_active'),
                'is_featured' => $request->has('is_featured'),
            ]);

            // 2. Upload parent images (shared across variants if no variant image)
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('products/' . $product->id, 's3');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'sort_order' => $index,
                    ]);
                }
            }

            $variantsInput = $request->input('variants', []);
$allVariantFiles = $request->file('variants'); // ✅ Get all files array

foreach ($variantsInput as $idx => $variantData) {
    // 3a. Upload variant image - FIXED (array access)
    $variantImagePath = null;
    
    if ($allVariantFiles && isset($allVariantFiles[$idx]['image'])) {
        $variantImage = $allVariantFiles[$idx]['image'];
        if ($variantImage && $variantImage->isValid()) {
            $variantImagePath = $variantImage->store('products/' . $product->id . '/variants', 's3');
        }
    }

    // 3b. Create variant record
    $variant = ProductVariant::create([
        'product_id' => $product->id,
        'sku' => $variantData['sku'],
        'price' => $variantData['price'],
        'sale_price' => $variantData['sale_price'] ?? null,
        'stock' => $variantData['stock'],
        'image_path' => $variantImagePath, // ✅ Will have value if uploaded
        'is_active' => true,
        'sort_order' => 0,
    ]);

    // 3c. Handle attributes (keep same)
    if (isset($variantData['attributes']) && is_array($variantData['attributes'])) {
        foreach ($variantData['attributes'] as $attrData) {
            $attribute = Attribute::firstOrCreate(
                ['slug' => \Str::slug($attrData['name'])],
                [
                    'name' => $attrData['name'],
                    'type' => 'text',
                    'sort_order' => 0,
                ]
            );

            $attributeValue = AttributeValue::firstOrCreate(
                [
                    'attribute_id' => $attribute->id,
                    'value' => $attrData['value'],
                ],
                ['sort_order' => 0]
            );

            ProductVariantAttribute::create([
                'product_variant_id' => $variant->id,
                'attribute_id' => $attribute->id,
                'attribute_value_id' => $attributeValue->id,
            ]);
        }
    }
}

            // Store product ID for success message (outside transaction)
            session(['created_product_id' => $product->id]);
        });

        // Success: Retrieve product & count variants
        $productId = session('created_product_id');
        $product = Product::with('variants')->find($productId);
        $variantsCount = $product->variants->count();

        return redirect()->route('admin.products.index')
            ->with('success', "Tạo sản phẩm \"{$product->name}\" thành công với {$variantsCount} biến thể!");

    } catch (\Illuminate\Validation\ValidationException $e) {
        // Validation errors (SKU duplicate, etc.)
        return back()->withInput()->withErrors($e->errors());
        
    } catch (\Exception $e) {
        // General errors (DB, S3 upload fail, etc.)
        \Log::error('Product creation failed: ' . $e->getMessage());
        return back()->withInput()->with('error', 'Lỗi tạo sản phẩm: ' . $e->getMessage());
    }
}


    public function show(Product $product)
    {
        // Load full relations (variants + attributes + images)
        $product->load(['category', 'images', 'variants.variantAttributes.attributeValue.attribute']);
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
{
    // Load đầy đủ relations
    $product->load([
        'category',
        'images',
        'variants.variantAttributes.attribute',
        'variants.variantAttributes.attributeValue'
    ]);

    // Categories cho dropdown
    $categories = Category::where('is_active', true)->orderBy('name')->get();

    return view('admin.products.edit', compact('product', 'categories'));
}

    public function update(Request $request, Product $product)
{
    // Validation
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:products,slug,' . $product->id,
        'category_id' => 'required|exists:categories,id',
        'description' => 'nullable|string',
        'specifications' => 'nullable|string',
        'brand' => 'nullable|string|max:255',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        
        // Parent images (new uploads)
        'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        
        // Variants validation
        'variants' => 'nullable|array',
        'variants.*.id' => 'nullable|exists:product_variants,id', // If exists = update, else create
        'variants.*.sku' => 'required|string|max:255',
        'variants.*.price' => 'required|numeric|min:0',
        'variants.*.sale_price' => 'nullable|numeric|min:0|lt:variants.*.price',
        'variants.*.stock' => 'required|integer|min:0',
        'variants.*.image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'variants.*.attributes' => 'required|array|min:1',
        'variants.*.attributes.*.name' => 'required|string|max:255',
        'variants.*.attributes.*.value' => 'required|string|max:255',
        
        // Delete flags
        'delete_images' => 'nullable|array', // IDs of images to delete
        'delete_variants' => 'nullable|array', // IDs of variants to delete
    ]);

    try {
        DB::transaction(function () use ($request, $validated, $product) {
            // 1. Update product base info
            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'description' => $request->description ?? '',
                'specifications' => $request->specifications ?? '',
                'brand' => $request->brand,
                'is_active' => $request->has('is_active'),
                'is_featured' => $request->has('is_featured'),
            ]);

            // 2. Upload new parent images (if any)
            if ($request->hasFile('images')) {
                $existingImagesCount = $product->images->count();
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('products/' . $product->id, 's3');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'is_primary' => ($existingImagesCount === 0 && $index === 0), // First image if no existing
                        'sort_order' => $existingImagesCount + $index,
                    ]);
                }
            }

            // 3. Delete parent images (if requested)
            if ($request->has('delete_images')) {
                foreach ($request->delete_images as $imageId) {
                    $image = ProductImage::find($imageId);
                    if ($image && $image->product_id === $product->id) {
                        Storage::disk('s3')->delete($image->image_path);
                        $image->delete();
                    }
                }
            }

            // 4. Delete variants (if requested)
            if ($request->has('delete_variants')) {
                foreach ($request->delete_variants as $variantId) {
                    $variant = ProductVariant::find($variantId);
                    if ($variant && $variant->product_id === $product->id) {
                        // Delete variant image from S3
                        if ($variant->image_path) {
                            Storage::disk('s3')->delete($variant->image_path);
                        }
                        // Delete variant (cascade delete attributes via foreign key)
                        $variant->delete();
                    }
                }
            }

            // 5. Update/Create variants
            $variantsInput = $request->input('variants', []);
            $allVariantFiles = $request->file('variants');

            foreach ($variantsInput as $idx => $variantData) {
                // Check if update existing or create new
                if (isset($variantData['id']) && $variantData['id']) {
                    // UPDATE existing variant
                    $variant = ProductVariant::find($variantData['id']);
                    
                    if (!$variant || $variant->product_id !== $product->id) {
                        continue; // Security: skip if not belongs to this product
                    }

                    // Upload new image if provided (replace old)
                    $variantImagePath = $variant->image_path; // Keep old by default
                    if ($allVariantFiles && isset($allVariantFiles[$idx]['image'])) {
                        $variantImage = $allVariantFiles[$idx]['image'];
                        if ($variantImage && $variantImage->isValid()) {
                            // Delete old image
                            if ($variant->image_path) {
                                Storage::disk('s3')->delete($variant->image_path);
                            }
                            // Upload new
                            $variantImagePath = $variantImage->store('products/' . $product->id . '/variants', 's3');
                        }
                    }

                    // Update variant
                    $variant->update([
                        'sku' => $variantData['sku'],
                        'price' => $variantData['price'],
                        'sale_price' => $variantData['sale_price'] ?? null,
                        'stock' => $variantData['stock'],
                        'image_path' => $variantImagePath,
                    ]);

                    // Update attributes (delete old, create new)
                    $variant->variantAttributes()->delete();
                    if (isset($variantData['attributes']) && is_array($variantData['attributes'])) {
                        foreach ($variantData['attributes'] as $attrData) {
                            $attribute = Attribute::firstOrCreate(
                                ['slug' => \Str::slug($attrData['name'])],
                                ['name' => $attrData['name'], 'type' => 'text', 'sort_order' => 0]
                            );

                            $attributeValue = AttributeValue::firstOrCreate(
                                ['attribute_id' => $attribute->id, 'value' => $attrData['value']],
                                ['sort_order' => 0]
                            );

                            ProductVariantAttribute::create([
                                'product_variant_id' => $variant->id,
                                'attribute_id' => $attribute->id,
                                'attribute_value_id' => $attributeValue->id,
                            ]);
                        }
                    }

                } else {
                    // CREATE new variant (same logic as store)
                    $variantImagePath = null;
                    if ($allVariantFiles && isset($allVariantFiles[$idx]['image'])) {
                        $variantImage = $allVariantFiles[$idx]['image'];
                        if ($variantImage && $variantImage->isValid()) {
                            $variantImagePath = $variantImage->store('products/' . $product->id . '/variants', 's3');
                        }
                    }

                    $variant = ProductVariant::create([
                        'product_id' => $product->id,
                        'sku' => $variantData['sku'],
                        'price' => $variantData['price'],
                        'sale_price' => $variantData['sale_price'] ?? null,
                        'stock' => $variantData['stock'],
                        'image_path' => $variantImagePath,
                        'is_active' => true,
                        'sort_order' => 0,
                    ]);

                    // Create attributes
                    if (isset($variantData['attributes']) && is_array($variantData['attributes'])) {
                        foreach ($variantData['attributes'] as $attrData) {
                            $attribute = Attribute::firstOrCreate(
                                ['slug' => \Str::slug($attrData['name'])],
                                ['name' => $attrData['name'], 'type' => 'text', 'sort_order' => 0]
                            );

                            $attributeValue = AttributeValue::firstOrCreate(
                                ['attribute_id' => $attribute->id, 'value' => $attrData['value']],
                                ['sort_order' => 0]
                            );

                            ProductVariantAttribute::create([
                                'product_variant_id' => $variant->id,
                                'attribute_id' => $attribute->id,
                                'attribute_value_id' => $attributeValue->id,
                            ]);
                        }
                    }
                }
            }
        });

        return redirect()->route('admin.products.index')
            ->with('success', "Cập nhật sản phẩm \"{$product->name}\" thành công!");

    } catch (\Exception $e) {
        \Log::error('Product update failed: ' . $e->getMessage());
        return back()->withInput()->with('error', 'Lỗi cập nhật sản phẩm: ' . $e->getMessage());
    }
}


    public function destroy(Product $product)
    {
        // Delete product + cascade variants/images (foreign keys onDelete cascade)
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Xóa sản phẩm thành công!');
    }

    public function deleteImage(Product $product, ProductImage $image)
    {
        // Delete image S3 + DB record
        Storage::disk('s3')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Xóa ảnh thành công!');
    }
}
