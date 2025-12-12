@extends('admin.layouts.app')
@section('title', 'Tạo Danh Mục')
@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Tạo Danh Mục Mới</h1>
</div>
<form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="bg-white shadow rounded-lg p-6">
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Tên danh mục</label>
            <input type="text" name="name" value="{{ old('name') }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md @error('name') border-red-500 @enderror">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Mô tả</label>
            <textarea name="description" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Hình ảnh (optional)</label>
            <input type="file" name="image" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
            @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Tạo</button>
        <a href="{{ route('admin.categories.index') }}" class="ml-4 px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Hủy</a>
    </div>
</form>
@endsection
