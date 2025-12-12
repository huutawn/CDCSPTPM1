<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // 1. Attributes table (global: Màu, Size, Chất liệu...)
        Schema::create('attributes', function (Blueprint $table) {
            $table->id();
            $table->string('name');  // Màu sắc
            $table->string('slug')->unique();  // mau-sac
            $table->enum('type', ['select', 'color', 'text'])->default('select');  // UI type
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 2. Attribute Values (values cho attributes: Đỏ, Xanh...)
        Schema::create('attribute_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attribute_id')->constrained()->onDelete('cascade');
            $table->string('value');  // Đỏ
            $table->string('hex_color')->nullable();  // #FF0000 (nếu type=color)
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 3. Product Variants (replace product price/stock → variant level)
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('sku')->unique();  // SKU-RED-M-1234567890
            $table->decimal('price', 10, 2);
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->integer('stock')->default(0);
            $table->string('image_path')->nullable();  // Override parent image nếu có
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 4. Product Variant Attributes (pivot: variant ↔ attributes)
        Schema::create('product_variant_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_variant_id')->constrained()->onDelete('cascade');
            $table->foreignId('attribute_id')->constrained()->onDelete('cascade');
            $table->foreignId('attribute_value_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            // Unique: 1 variant không thể có 2 values cho cùng attribute (e.g. không thể Đỏ+Xanh cùng Màu)
            $table->unique(['product_variant_id', 'attribute_id'], 'variant_attr_unique');
        });

        // 5. User Addresses (for checkout saved addresses)
        Schema::create('user_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');  // Tên người nhận
            $table->string('phone', 20);
            $table->text('address');  // Địa chỉ chi tiết
            $table->string('city')->nullable();  // Tỉnh/Thành
            $table->string('district')->nullable();  // Quận/Huyện
            $table->string('ward')->nullable();  // Phường/Xã
            $table->enum('type', ['home', 'office'])->default('home');
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        // 6. Modify order_items: Add variant_id (replace direct product price/stock)
        // Schema::table('order_items', function (Blueprint $table) {
        //     $table->foreignId('product_variant_id')->nullable()->after('product_id')->constrained()->onDelete('restrict');
        //     // Giữ product_id cho parent info, variant_id cho exact variant (SKU/attributes)
        // });

        // 7. Modify orders: Add user_address_id snapshot (lưu address dùng khi order)
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_address_id')->nullable()->after('user_id')->constrained('user_addresses')->onDelete('set null');
            // Snapshot: name/phone/address đã lưu, nhưng link address_id cho history
        });

        // 8. Modify products: Remove price/stock (chuyển vào variants)
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['price', 'sale_price', 'stock', 'sku']);  // Variants handle
            // Giữ: name, slug, description, category_id, brand, is_active, is_featured
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_address_id']);
            $table->dropColumn('user_address_id');
        });
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['product_variant_id']);
            $table->dropColumn('product_variant_id');
        });
        Schema::dropIfExists('product_variant_attributes');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('attribute_values');
        Schema::dropIfExists('attributes');
        Schema::dropIfExists('user_addresses');
        
        // Restore products columns (nếu rollback)
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->integer('stock')->default(0);
            $table->string('sku')->nullable();
        });
    }
};
