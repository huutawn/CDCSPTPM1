<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
    $categories = Category::active()->orderBy('name')->get();
    $featuredProducts = Product::with('primaryImage', 'variants')->where('is_featured', true)->latest()->take(4)->get();
    $newArrivals = Product::with('primaryImage', 'variants')->latest()->take(4)->get();
    return view('home', compact('categories', 'featuredProducts', 'newArrivals'));
}

}
