@extends('admin.layouts.app')

@section('title', 'Tạo Sản Phẩm Mới')

@section('content')
<div class="max-w-5xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Tạo Sản Phẩm Mới</h1>
        <p class="mt-1 text-sm text-gray-600">Nhập thông tin sản phẩm cơ bản. Biến thể sẽ được thêm sau.</p>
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

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="bg-white shadow-lg rounded-lg overflow-hidden">
        @csrf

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
                        value="{{ old('name') }}" 
                        required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Nhập tên sản phẩm (VD: Áo thun cotton basic)"
                        onkeyup="generateSlug()"
                    >
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Slug (Auto-generated) --}}
                <div class="mb-4">
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">
                        Slug (URL) <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="slug" 
                        id="slug" 
                        value="{{ old('slug') }}" 
                        required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50"
                        placeholder="slug-tu-dong-gen"
                    >
                    <p class="mt-1 text-xs text-gray-500">Tự động tạo từ tên sản phẩm. Có thể chỉnh sửa.</p>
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
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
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
                    <label for="brand" class="block text-sm font-medium text-gray-700 mb-1">
                        Thương Hiệu
                    </label>
                    <input 
                        type="text" 
                        name="brand" 
                        id="brand" 
                        value="{{ old('brand') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="VD: Nike, Adidas, Local Brand..."
                    >
                    @error('brand')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                        Mô Tả Sản Phẩm
                    </label>
                    <textarea 
                        name="description" 
                        id="description" 
                        rows="4" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Mô tả chi tiết về sản phẩm..."
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Specifications --}}
                <div class="mb-4">
                    <label for="specifications" class="block text-sm font-medium text-gray-700 mb-1">
                        Thông Số Kỹ Thuật
                    </label>
                    <textarea 
                        name="specifications" 
                        id="specifications" 
                        rows="3" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="VD: Chất liệu: Cotton 100%, Form: Regular fit, Xuất xứ: Việt Nam..."
                    >{{ old('specifications') }}</textarea>
                    @error('specifications')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Section 2: Hình Ảnh --}}
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Hình Ảnh Sản Phẩm</h2>

                <div class="mb-4">
                    <label for="images" class="block text-sm font-medium text-gray-700 mb-1">
                        Upload Hình Ảnh (Multiple)
                    </label>
                    <input 
                        type="file" 
                        name="images[]" 
                        id="images" 
                        multiple 
                        accept="image/jpeg,image/png,image/jpg,image/webp" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                        onchange="previewImages(event)"
                    >
                    <p class="mt-1 text-xs text-gray-500">Chọn nhiều ảnh (JPEG, PNG, WEBP, max 2MB mỗi ảnh). Ảnh đầu tiên sẽ là ảnh chính.</p>
                    @error('images.*')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Image Previews --}}
                <div id="imagePreviews" class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4"></div>
            </div>

            {{-- Section 3: Trạng Thái --}}
            <div>
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Trạng Thái</h2>

                <div class="flex items-center space-x-6">
                    <label class="flex items-center cursor-pointer">
                        <input 
                            type="checkbox" 
                            name="is_active" 
                            value="1" 
                            {{ old('is_active', true) ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                        >
                        <span class="ml-2 text-sm font-medium text-gray-700">Kích hoạt sản phẩm</span>
                    </label>

                    <label class="flex items-center cursor-pointer">
                        <input 
                            type="checkbox" 
                            name="is_featured" 
                            value="1" 
                            {{ old('is_featured') ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                        >
                        <span class="ml-2 text-sm font-medium text-gray-700">Sản phẩm nổi bật</span>
                    </label>
                </div>
            </div>


            {{-- Section 4: Thuộc Tính Sản Phẩm (Attributes) - Part 2.3 --}}
<div class="border-b border-gray-200 pb-6">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h2 class="text-xl font-semibold text-gray-900">Thuộc Tính Sản Phẩm</h2>
            <p class="text-sm text-gray-600 mt-1">Chọn thuộc tính (màu sắc, size...) và nhập các giá trị phân cách bằng dấu phẩy</p>
        </div>
        <button 
            type="button" 
            onclick="addAttributeField()" 
            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm"
        >
            + Thêm Thuộc Tính
        </button>
    </div>

{{-- Attributes Container (free-form input - không dropdown) --}}
<div id="attributesContainer" class="space-y-4">
    {{-- Initial attribute field --}}
    <div class="attribute-field bg-gray-50 p-4 rounded-lg border border-gray-200" data-index="0">
        <div class="flex items-start space-x-4">
            {{-- Attribute Name Input (Free-form) --}}
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tên Thuộc Tính</label>
                <input 
                    type="text" 
                    name="attributes[0][name]" 
                    class="attribute-name w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                    placeholder="VD: Màu sắc, Size, Chất liệu..."
                    oninput="updateAttributePreview()"
                >
                <p class="text-xs text-gray-500 mt-1">Nhập tên thuộc tính tùy ý</p>
            </div>

            {{-- Values Input (Comma-separated) --}}
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Giá Trị (phân cách bởi dấu ,)</label>
                <input 
                    type="text" 
                    name="attributes[0][values]" 
                    class="attribute-values w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                    placeholder="VD: Đỏ, Cam, Vàng hoặc M, L, XL"
                    oninput="updateAttributePreview()"
                >
                <p class="text-xs text-gray-500 mt-1">Nhập các giá trị, phân cách bằng dấu phẩy</p>
            </div>

            {{-- Remove Button --}}
            <div class="pt-6">
                <button 
                    type="button" 
                    onclick="removeAttributeField(this)" 
                    class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 text-sm"
                    title="Xóa thuộc tính"
                >
                    Xóa
                </button>
            </div>
        </div>
    </div>
</div>

    {{-- Attributes Preview (realtime show selected) --}}
    <div id="attributesPreview" class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg hidden">
        <h3 class="text-sm font-semibold text-blue-900 mb-2">Preview Thuộc Tính Đã Chọn:</h3>
        <div id="previewContent" class="text-sm text-blue-800"></div>
    </div>
</div>
{{-- Button Generate Variants (Part 2.4) --}}
<div class="border-b border-gray-200 pb-6">
    <button 
        type="button" 
        onclick="generateVariants()" 
        class="w-full px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-lg hover:from-purple-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-purple-500 font-semibold text-lg shadow-lg"
    >
        🎨 Tạo Biến Thể Tự Động
    </button>
    <p class="text-sm text-gray-600 text-center mt-2">Click để tự động tạo tất cả biến thể dựa trên thuộc tính đã chọn</p>
</div>

{{-- Section 5: Variants Grid (Generated by JS) --}}
<div id="variantsSection" class="hidden">
    <div class="border-b border-gray-200 pb-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Biến Thể Sản Phẩm</h2>
                <p class="text-sm text-gray-600 mt-1">Nhập giá và số lượng tồn kho cho từng biến thể</p>
            </div>
            <div class="bg-blue-100 px-4 py-2 rounded-lg">
                <span class="text-sm font-semibold text-blue-800">Tổng: <span id="variantsCount">0</span> biến thể</span>
            </div>
        </div>

        {{-- General Variant Errors --}}
        @if($errors->has('variants') || $errors->has('variants.*'))
            <div class="mb-4 bg-red-50 border-l-4 border-red-400 p-4 rounded">
                <p class="font-bold text-red-800">Có lỗi với dữ liệu biến thể:</p>
                <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                    @foreach($errors->get('variants.*') as $key => $messages)
                        @foreach($messages as $message)
                            <li>{{ $message }} (Dòng: {{ intval(explode('.', $key)[1]) + 1 }})</li>
                        @endforeach
                    @endforeach
                    @if($errors->has('variants'))
                         <li>{{ $errors->first('variants') }}</li>
                    @endif
                </ul>
            </div>
        @endif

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
                    {{-- Rows generated by JS --}}
                </tbody>
            </table>
        </div>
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
                Tạo Sản Phẩm 
            </button>
        </div>
    </form>
</div>

{{-- JavaScript: Auto Slug + Image Previews --}}
<script>
    // Auto-generate slug from product name
    function generateSlug() {
        const name = document.getElementById('name').value;
        const slug = name
            .toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '') // Remove Vietnamese accents
            .replace(/đ/g, 'd').replace(/Đ/g, 'D')
            .replace(/[^a-z0-9\s-]/g, '') // Remove special chars
            .trim()
            .replace(/\s+/g, '-') // Replace spaces with -
            .replace(/-+/g, '-'); // Remove consecutive -
        
        document.getElementById('slug').value = slug;
    }

    // Preview selected images (thumbnails)
    function previewImages(event) {
        const previewContainer = document.getElementById('imagePreviews');
        previewContainer.innerHTML = ''; // Clear previous previews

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
                    <div class="absolute top-2 left-2 bg-blue-500 text-white text-xs px-2 py-1 rounded">
                        ${index === 0 ? 'Ảnh chính' : `Ảnh ${index + 1}`}
                    </div>
                `;
                previewContainer.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }
    
</script>
{{-- JavaScript: Dynamic Attributes Fields + Preview (Free-form) --}}
<script>
    let attributeIndex = 1;

    // Add new attribute field (free-form)
    function addAttributeField() {
        const container = document.getElementById('attributesContainer');

        const fieldHTML = `
            <div class="attribute-field bg-gray-50 p-4 rounded-lg border border-gray-200" data-index="${attributeIndex}">
                <div class="flex items-start space-x-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tên Thuộc Tính</label>
                        <input 
                            type="text" 
                            name="attributes[${attributeIndex}][name]" 
                            class="attribute-name w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="VD: Màu sắc, Size, Chất liệu..."
                            oninput="updateAttributePreview()"
                        >
                        <p class="text-xs text-gray-500 mt-1">Nhập tên thuộc tính tùy ý</p>
                    </div>

                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Giá Trị (phân cách bởi dấu ,)</label>
                        <input 
                            type="text" 
                            name="attributes[${attributeIndex}][values]" 
                            class="attribute-values w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="VD: Đỏ, Cam, Vàng hoặc M, L, XL"
                            oninput="updateAttributePreview()"
                        >
                        <p class="text-xs text-gray-500 mt-1">Nhập các giá trị, phân cách bằng dấu phẩy</p>
                    </div>

                    <div class="pt-6">
                        <button 
                            type="button" 
                            onclick="removeAttributeField(this)" 
                            class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 text-sm"
                        >
                            Xóa
                        </button>
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', fieldHTML);
        attributeIndex++;
        updateAttributePreview();
    }

    // Remove attribute field
    function removeAttributeField(button) {
        const field = button.closest('.attribute-field');
        field.remove();
        updateAttributePreview();
    }

    // Update attributes preview (realtime - simple parse inputs)
    function updateAttributePreview() {
        const fields = document.querySelectorAll('.attribute-field');
        const preview = document.getElementById('attributesPreview');
        const previewContent = document.getElementById('previewContent');
        
        let previewHTML = '';
        let hasAttributes = false;

        fields.forEach(field => {
            const nameInput = field.querySelector('.attribute-name');
            const valuesInput = field.querySelector('.attribute-values');
            
            if (nameInput && valuesInput && nameInput.value.trim() && valuesInput.value.trim()) {
                const attrName = nameInput.value.trim();
                const values = valuesInput.value.trim();
                
                previewHTML += `<div class="mb-1"><strong>${attrName}:</strong> ${values}</div>`;
                hasAttributes = true;
            }
        });

        if (hasAttributes) {
            previewContent.innerHTML = previewHTML;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
    }

    // Initialize preview on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateAttributePreview();
    });
</script>

{{-- JavaScript: Generate Variants Grid (Cartesian Product) --}}
<script>
    let variantsData = []; // Store generated variants
    let variantIndex = 0;

    // Main function: Generate variants from attributes
    function generateVariants() {
    // 1. Collect attributes & values from form (free-form inputs)
    const attributeFields = document.querySelectorAll('.attribute-field');
    const attributesArray = [];

    attributeFields.forEach((field, idx) => {
        const nameInput = field.querySelector('.attribute-name');
        const valuesInput = field.querySelector('.attribute-values');

        if (nameInput && valuesInput && nameInput.value.trim() && valuesInput.value.trim()) {
            const attrName = nameInput.value.trim();
            const values = valuesInput.value.split(',').map(v => v.trim()).filter(v => v);

            if (values.length > 0) {
                attributesArray.push({
                    name: attrName,
                    values: values
                });
            }
        }
    });

        // 2. Validate: At least 1 attribute
        if (attributesArray.length === 0) {
            alert('⚠️ Vui lòng chọn ít nhất 1 thuộc tính và nhập giá trị!');
            return;
        }

        // 3. Cartesian product: Generate all combinations
        const combinations = cartesianProduct(attributesArray.map(attr => attr.values));
        
        // 4. Generate variants data
        variantsData = combinations.map((combo, index) => {
            const variantName = combo.join(' - '); // e.g. "Đỏ - M"
            const sku = generateSKU(combo); // Auto-gen SKU

            return {
                index: variantIndex++,
                name: variantName,
                sku: sku,
                price: '',
                sale_price: '',
                stock: 0,
                attributes: attributesArray.map((attr, i) => ({
                    attribute_id: attr.id,
                    attribute_name: attr.name,
                    value: combo[i]
                }))
            };
        });

        // 5. Render variants table
        renderVariantsTable();

        // 6. Show variants section
        document.getElementById('variantsSection').classList.remove('hidden');
        
        // 7. Scroll to variants section
        document.getElementById('variantsSection').scrollIntoView({ behavior: 'smooth', block: 'start' });

        // 8. Update count
        document.getElementById('variantsCount').textContent = variantsData.length;
    }

    // Cartesian product helper (recursive)
    function cartesianProduct(arrays) {
        if (arrays.length === 0) return [[]];
        if (arrays.length === 1) return arrays[0].map(v => [v]);

        const [first, ...rest] = arrays;
        const restProduct = cartesianProduct(rest);

        return first.flatMap(value => 
            restProduct.map(combo => [value, ...combo])
        );
    }

    // Generate SKU: {slug}-{values}-{timestamp}
    function generateSKU(combo) {
        const slug = document.getElementById('slug').value || 'product';
        const valuesSlug = combo.map(v => 
            v.toLowerCase()
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd')
                .replace(/[^a-z0-9]/g, '')
        ).join('-');
        const timestamp = Date.now().toString().slice(-6); // Last 6 digits timestamp

        return `${slug}-${valuesSlug}-${timestamp}`.toUpperCase();
    }

    // Render variants table HTML
   // Render variants table HTML
function renderVariantsTable(errors = {}) {
    const tbody = document.getElementById('variantsTableBody');
    tbody.innerHTML = '';

    // Helper to get error message
    const getError = (key) => {
        return errors[key] ? `<p class="mt-1 text-xs text-red-600">${errors[key][0]}</p>` : '';
    };

    variantsData.forEach((variant, idx) => {
        const row = document.createElement('tr');
        row.className = 'hover:bg-gray-50';
        
        const skuError = getError(`variants.${idx}.sku`);
        const priceError = getError(`variants.${idx}.price`);
        const salePriceError = getError(`variants.${idx}.sale_price`);
        const stockError = getError(`variants.${idx}.stock`);
        const imageError = getError(`variants.${idx}.image`);

        row.innerHTML = `
            <td class="px-4 py-3 align-top">
                <div class="text-sm font-medium text-gray-900">${variant.name}</div>
                <div class="text-xs text-gray-500">
                    ${variant.attributes.map(a => `${a.attribute_name}: ${a.value}`).join(' | ')}
                </div>
            </td>
            <td class="px-4 py-3 align-top">
                <input 
                    type="text" 
                    name="variants[${idx}][sku]" 
                    value="${variant.sku}" 
                    required
                    class="w-full px-2 py-1 text-sm border ${skuError ? 'border-red-500' : 'border-gray-300'} rounded focus:ring-1 focus:ring-blue-500"
                >
                ${skuError}
            </td>
            <td class="px-4 py-3 align-top">
                <input 
                    type="number" 
                    name="variants[${idx}][price]" 
                    value="${variant.price}" 
                    required
                    min="0"
                    step="1000"
                    placeholder="150000"
                    class="w-full px-2 py-1 text-sm border ${priceError ? 'border-red-500' : 'border-gray-300'} rounded focus:ring-1 focus:ring-blue-500"
                >
                ${priceError}
            </td>
            <td class="px-4 py-3 align-top">
                <input 
                    type="number" 
                    name="variants[${idx}][sale_price]" 
                    value="${variant.sale_price}" 
                    min="0"
                    step="1000"
                    placeholder="120000"
                    class="w-full px-2 py-1 text-sm border ${salePriceError ? 'border-red-500' : 'border-gray-300'} rounded focus:ring-1 focus:ring-blue-500"
                >
                ${salePriceError}
            </td>
            <td class="px-4 py-3 align-top">
                <input 
                    type="number" 
                    name="variants[${idx}][stock]" 
                    value="${variant.stock}" 
                    required
                    min="0"
                    placeholder="10"
                    class="w-full px-2 py-1 text-sm border ${stockError ? 'border-red-500' : 'border-gray-300'} rounded focus:ring-1 focus:ring-blue-500"
                >
                ${stockError}
            </td>
            <td class="px-4 py-3 align-top">
                <input 
                    type="file" 
                    name="variants[${idx}][image]" 
                    accept="image/*"
                    class="w-full text-xs border ${imageError ? 'border-red-500' : 'border-gray-300'} rounded"
                >
                <p class="text-xs text-gray-500 mt-1">Nếu trống → Dùng ảnh sản phẩm</p>
                ${imageError}
            </td>
            <td class="px-4 py-3 text-center align-top">
                <button 
                    type="button" 
                    onclick="removeVariantRow(${idx})" 
                    class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-xs"
                    title="Xóa biến thể"
                >
                    Xóa
                </button>
            </td>
        `;

        // Hidden inputs for attributes
        variant.attributes.forEach((attr, attrIdx) => {
            const hiddenAttrName = document.createElement('input');
            hiddenAttrName.type = 'hidden';
            hiddenAttrName.name = `variants[${idx}][attributes][${attrIdx}][name]`;
            hiddenAttrName.value = attr.attribute_name;

            const hiddenAttrValue = document.createElement('input');
            hiddenAttrValue.type = 'hidden';
            hiddenAttrValue.name = `variants[${idx}][attributes][${attrIdx}][value]`;
            hiddenAttrValue.value = attr.value;

            row.appendChild(hiddenAttrName);
            row.appendChild(hiddenAttrValue);
        });

        // ✅ CRITICAL: Append row to table
        tbody.appendChild(row);
    });
}


    // Remove variant row
    function removeVariantRow(index) {
        // Remove from variantsData
        variantsData = variantsData.filter((v, i) => i !== index);
        
        // Re-render table (update indexes)
        renderVariantsTable();
        
        // Update count
        document.getElementById('variantsCount').textContent = variantsData.length;

        // Hide section if no variants
        if (variantsData.length === 0) {
            document.getElementById('variantsSection').classList.add('hidden');
        }
    }

    // On page load, check for old variant data (from validation failure)
    document.addEventListener('DOMContentLoaded', function() {
        const oldVariants = @json(old('variants'));
        const errors = @json($errors->toArray());

        if (oldVariants && Array.isArray(oldVariants)) {
            // Re-populate variantsData from old input
            variantsData = oldVariants.map((variant, index) => {
                const attributes = variant.attributes || [];
                const variantName = attributes.map(a => a.value).join(' - ');

                return {
                    index: variantIndex++,
                    name: variantName,
                    sku: variant.sku || '',
                    price: variant.price || '',
                    sale_price: variant.sale_price || '',
                    stock: variant.stock || 0,
                    attributes: attributes.map(attr => ({
                        attribute_name: attr.name,
                        value: attr.value
                    }))
                };
            });

            // Render table with old data and errors
            renderVariantsTable(errors);

            // Show section and update count
            document.getElementById('variantsSection').classList.remove('hidden');
            document.getElementById('variantsCount').textContent = variantsData.length;
        }
    });
</script>

@endsection
