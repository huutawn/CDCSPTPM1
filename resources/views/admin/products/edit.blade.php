@extends('admin.layouts.app')

@section('title', 'Chỉnh Sửa Sản Phẩm')

@section('content')
<div class="max-w-5xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Chỉnh Sửa Sản Phẩm</h1>
        <p class="mt-1 text-sm text-gray-600">Cập nhật thông tin sản phẩm và biến thể.</p>
    </div>

    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded">
            <p class="text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-400 p-4 rounded">
            <p class="text-red-700">{{ session('error') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="bg-white shadow-lg rounded-lg overflow-hidden">
        @csrf
        @method('PUT')

        <div class="p-6 space-y-6">
            {{-- Section 1: Thông Tin Cơ Bản --}}
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Thông Tin Cơ Bản</h2>

                {{-- Name --}}
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                        Tên Sản Phẩm <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="name" 
                        id="name" 
                        value="{{ old('name', $product->name) }}" 
                        required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        onkeyup="generateSlug()"
                    >
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Slug --}}
                <div class="mb-4">
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">
                        Slug (URL) <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="slug" 
                        id="slug" 
                        value="{{ old('slug', $product->slug) }}" 
                        required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50"
                    >
                    @error('slug')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category --}}
                <div class="mb-4">
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Danh Mục <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="category_id" 
                        id="category_id" 
                        required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Brand --}}
                <div class="mb-4">
                    <label for="brand" class="block text-sm font-medium text-gray-700 mb-1">Thương Hiệu</label>
                    <input 
                        type="text" 
                        name="brand" 
                        id="brand" 
                        value="{{ old('brand', $product->brand) }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    @error('brand')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Mô Tả</label>
                    <textarea 
                        name="description" 
                        id="description" 
                        rows="4" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Specifications --}}
                <div class="mb-4">
                    <label for="specifications" class="block text-sm font-medium text-gray-700 mb-1">Thông Số Kỹ Thuật</label>
                    <textarea 
                        name="specifications" 
                        id="specifications" 
                        rows="3" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >{{ old('specifications', $product->specifications) }}</textarea>
                    @error('specifications')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Section 2: Hình Ảnh Hiện Có --}}
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Hình Ảnh Sản Phẩm</h2>

                {{-- Existing Images --}}
                @if($product->images->count() > 0)
                    <div class="mb-4">
                        <h3 class="text-sm font-medium text-gray-700 mb-2">Ảnh hiện có:</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            @foreach($product->images as $image)
                                <div class="relative group">
                                    <img src="{{ $image->public_url }}" alt="Image" class="w-full h-32 object-cover rounded-lg border-2 border-gray-300">
                                    <div class="absolute top-2 left-2 bg-blue-500 text-white text-xs px-2 py-1 rounded">
                                        {{ $image->is_primary ? 'Chính' : 'Phụ' }}
                                    </div>
                                    <button 
                                        type="button" 
                                        onclick="deleteImage({{ $image->id }})" 
                                        class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 opacity-0 group-hover:opacity-100 transition"
                                        title="Xóa ảnh"
                                    >
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M6 2l2-2h4l2 2h4v2H2V2h4zM3 6h14l-1 14H4L3 6z"/></svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Upload New Images --}}
                <div class="mb-4">
                    <label for="images" class="block text-sm font-medium text-gray-700 mb-1">
                        Thêm Ảnh Mới (Multiple)
                    </label>
                    <input 
                        type="file" 
                        name="images[]" 
                        id="images" 
                        multiple 
                        accept="image/*" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                        onchange="previewImages(event)"
                    >
                    <p class="mt-1 text-xs text-gray-500">Ảnh mới sẽ được thêm vào danh sách hiện có.</p>
                </div>

                {{-- Image Previews --}}
                <div id="imagePreviews" class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4"></div>

                {{-- Hidden inputs for images to delete --}}
                <input type="hidden" name="delete_images[]" id="deleteImagesInput" value="">
            </div>

            {{-- Section 3: Biến Thể --}}
            <div class="border-b border-gray-200 pb-6">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">Biến Thể Sản Phẩm</h2>
                        <p class="text-sm text-gray-600 mt-1">Cập nhật hoặc thêm biến thể mới</p>
                    </div>
                    <button 
                        type="button" 
                        onclick="addNewVariant()" 
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm"
                    >
                        + Thêm Biến Thể Mới
                    </button>
                </div>

                {{-- Variants Table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Biến Thể</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">SKU</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Giá (₫)</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Giá Sale (₫)</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Tồn Kho</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Ảnh</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase">Xóa</th>
                            </tr>
                        </thead>
                        <tbody id="variantsTableBody" class="bg-white divide-y divide-gray-200">
                            @foreach($product->variants as $idx => $variant)
                                <tr data-variant-id="{{ $variant->id }}">
                                    <td class="px-4 py-3 align-top">
                                        <div class="text-sm font-medium text-gray-900">{{ $variant->display_name }}</div>
                                        <div class="text-xs text-gray-500">
                                            @foreach($variant->variantAttributes as $va)
                                                {{ $va->attribute->name }}: {{ $va->attributeValue->value }}
                                                @if(!$loop->last) | @endif
                                            @endforeach
                                        </div>
                                        {{-- Hidden ID --}}
                                        <input type="hidden" name="variants[{{ $idx }}][id]" value="{{ $variant->id }}">
                                        {{-- Hidden attributes --}}
                                        @foreach($variant->variantAttributes as $attrIdx => $va)
                                            <input type="hidden" name="variants[{{ $idx }}][attributes][{{ $attrIdx }}][name]" value="{{ $va->attribute->name }}">
                                            <input type="hidden" name="variants[{{ $idx }}][attributes][{{ $attrIdx }}][value]" value="{{ $va->attributeValue->value }}">
                                        @endforeach
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <input 
                                            type="text" 
                                            name="variants[{{ $idx }}][sku]" 
                                            value="{{ old("variants.$idx.sku", $variant->sku) }}" 
                                            required
                                            class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-blue-500"
                                        >
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <input 
                                            type="number" 
                                            name="variants[{{ $idx }}][price]" 
                                            value="{{ old("variants.$idx.price", $variant->price) }}" 
                                            required
                                            min="0"
                                            step="1000"
                                            class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-blue-500"
                                        >
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <input 
                                            type="number" 
                                            name="variants[{{ $idx }}][sale_price]" 
                                            value="{{ old("variants.$idx.sale_price", $variant->sale_price) }}" 
                                            min="0"
                                            step="1000"
                                            class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-blue-500"
                                        >
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <input 
                                            type="number" 
                                            name="variants[{{ $idx }}][stock]" 
                                            value="{{ old("variants.$idx.stock", $variant->stock) }}" 
                                            required
                                            min="0"
                                            class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-blue-500"
                                        >
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        @if($variant->image_path)
                                            <img src="{{ $variant->public_url }}" alt="Variant" class="w-16 h-16 object-cover rounded mb-2">
                                        @endif
                                        <input 
                                            type="file" 
                                            name="variants[{{ $idx }}][image]" 
                                            accept="image/*"
                                            class="w-full text-xs border border-gray-300 rounded"
                                        >
                                        <p class="text-xs text-gray-500 mt-1">{{ $variant->image_path ? 'Thay ảnh' : 'Thêm ảnh' }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-center align-top">
                                        <button 
                                            type="button" 
                                            onclick="deleteVariant({{ $variant->id }}, this)" 
                                            class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-xs"
                                        >
                                            Xóa
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Hidden inputs for variants to delete --}}
                <input type="hidden" name="delete_variants[]" id="deleteVariantsInput" value="">
            </div>

            {{-- Section 4: Trạng Thái --}}
            <div>
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Trạng Thái</h2>

                <div class="flex items-center space-x-6">
                    <label class="flex items-center cursor-pointer">
                        <input 
                            type="checkbox" 
                            name="is_active" 
                            value="1" 
                            {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                        >
                        <span class="ml-2 text-sm font-medium text-gray-700">Kích hoạt</span>
                    </label>

                    <label class="flex items-center cursor-pointer">
                        <input 
                            type="checkbox" 
                            name="is_featured" 
                            value="1" 
                            {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                        >
                        <span class="ml-2 text-sm font-medium text-gray-700">Nổi bật</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Submit Buttons --}}
        <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
            <a 
                href="{{ route('admin.products.index') }}" 
                class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
                Hủy
            </a>
            <button 
                type="submit" 
                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
                Cập Nhật Sản Phẩm
            </button>
        </div>
    </form>
</div>

{{-- JavaScript --}}
<script>
    let variantIndex = {{ $product->variants->count() }}; // Start from existing count
    let imagesToDelete = [];
    let variantsToDelete = [];

    // Auto-generate slug
    function generateSlug() {
        const name = document.getElementById('name').value;
        const slug = name
            .toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd').replace(/Đ/g, 'D')
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        
        document.getElementById('slug').value = slug;
    }

    // Preview images
    function previewImages(event) {
        const previewContainer = document.getElementById('imagePreviews');
        previewContainer.innerHTML = '';

        const files = event.target.files;
        if (files.length === 0) return;

        Array.from(files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative group';
                div.innerHTML = `
                    <img src="${e.target.result}" alt="Preview ${index + 1}" 
                         class="w-full h-32 object-cover rounded-lg border-2 border-gray-300">
                    <div class="absolute top-2 left-2 bg-green-500 text-white text-xs px-2 py-1 rounded">
                        Mới
                    </div>
                `;
                previewContainer.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }

    // Delete existing image
    function deleteImage(imageId) {
        if (!confirm('Xóa ảnh này?')) return;
        
        imagesToDelete.push(imageId);
        document.getElementById('deleteImagesInput').value = imagesToDelete.join(',');
        
        // Hide image visually
        event.target.closest('.group').style.display = 'none';
    }

    // Delete variant
    function deleteVariant(variantId, button) {
        if (!confirm('Xóa biến thể này?')) return;
        
        if (variantId) {
            variantsToDelete.push(variantId);
            document.getElementById('deleteVariantsInput').value = variantsToDelete.join(',');
        }
        
        // Remove row
        button.closest('tr').remove();
    }

    // Add new variant
    function addNewVariant() {
        const tbody = document.getElementById('variantsTableBody');
        
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="px-4 py-3 align-top">
                <input type="text" name="variants[${variantIndex}][attributes][0][name]" placeholder="Màu sắc" required class="w-full px-2 py-1 text-sm border rounded mb-1">
                <input type="text" name="variants[${variantIndex}][attributes][0][value]" placeholder="Đỏ" required class="w-full px-2 py-1 text-sm border rounded">
            </td>
            <td class="px-4 py-3 align-top">
                <input type="text" name="variants[${variantIndex}][sku]" placeholder="SKU" required class="w-full px-2 py-1 text-sm border rounded">
            </td>
            <td class="px-4 py-3 align-top">
                <input type="number" name="variants[${variantIndex}][price]" placeholder="150000" required min="0" step="1000" class="w-full px-2 py-1 text-sm border rounded">
            </td>
            <td class="px-4 py-3 align-top">
                <input type="number" name="variants[${variantIndex}][sale_price]" placeholder="120000" min="0" step="1000" class="w-full px-2 py-1 text-sm border rounded">
            </td>
            <td class="px-4 py-3 align-top">
                <input type="number" name="variants[${variantIndex}][stock]" placeholder="10" required min="0" class="w-full px-2 py-1 text-sm border rounded">
            </td>
            <td class="px-4 py-3 align-top">
                <input type="file" name="variants[${variantIndex}][image]" accept="image/*" class="w-full text-xs border rounded">
            </td>
            <td class="px-4 py-3 text-center align-top">
                <button type="button" onclick="deleteVariant(null, this)" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-xs">Xóa</button>
            </td>
        `;
        
        tbody.appendChild(row);
        variantIndex++;
    }
</script>
@endsection
