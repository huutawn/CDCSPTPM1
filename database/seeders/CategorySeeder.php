<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
    ['name' => 'Áo Thun', 'slug' => 'ao-thun'],
    ['name' => 'Áo Sơ Mi', 'slug' => 'ao-so-mi'],
    ['name' => 'Quần Jeans', 'slug' => 'quan-jeans'],
    ['name' => 'Quần Tây', 'slug' => 'quan-tay'],
    ['name' => 'Giày Thể Thao', 'slug' => 'giay-the-thao'],
    ['name' => 'Giày Da', 'slug' => 'giay-da'],
    ['name' => 'Phụ Kiện', 'slug' => 'phu-kien'],
    ['name' => 'Áo Khoác', 'slug' => 'ao-khoac'],
    ['name' => 'Váy', 'slug' => 'vay'],
    ['name' => 'Đồng Hồ', 'slug' => 'dong-ho'],
    ['name' => 'Đầm', 'slug' => 'dam'],
    ['name' => 'Chân Váy', 'slug' => 'chan-vay'],
    ['name' => 'Áo Ngắn Tay Nữ', 'slug' => 'ao-ngan-tay-nu'],
    ['name' => 'Quần Nữ', 'slug' => 'quan-nu'],
    ['name' => 'Giày Nữ', 'slug' => 'giay-nu'],
    ['name' => 'Túi Xách', 'slug' => 'tui-xach'],
];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
