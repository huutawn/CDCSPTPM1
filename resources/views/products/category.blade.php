@extends('layouts.public')
@section('title', $category->name)
@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-8">{{ $category->name }} ({{ $category->name }})</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            {{-- Card giống index --}}
            <div class="bg-white rounded-lg shadow p-4">
                {{-- Image, name, price, add cart như index --}}
            </div>
        @empty
            <p class="col-span-full text-center">Chưa có sản phẩm trong danh mục này.</p>
        @endforelse
    </div>
    {{ $products->links() }}
</div>
@endsection
