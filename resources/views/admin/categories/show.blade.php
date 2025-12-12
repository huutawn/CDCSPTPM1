@extends('admin.layouts.app')
@section('title', 'Chi Tiết Danh Mục')
@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h1>{{ $category->name }}</h1>
    <p>Slug: {{ $category->slug }}</p>
    <p>Mô tả: {{ $category->description }}</p>
    @if($category->image) <img src="{{ asset('storage/' . $category->image) }}" alt="" class="w-32 h-32"> @endif
    <p>Sản phẩm: {{ $category->products->count() }}</p>
    <a href="{{ route('admin.categories.edit', $category) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Sửa</a>
</div>
@endsection
