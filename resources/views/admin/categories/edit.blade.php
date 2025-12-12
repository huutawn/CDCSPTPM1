@extends('admin.layouts.app')
@section('title', 'Sửa Danh Mục')
@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Sửa Danh Mục: {{ $category->name }}</h1>
</div>
<form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="bg-white shadow rounded-lg p-6">
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Tên danh mục</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md @error('name') border-red-500 @enderror">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <!-- Tương tự description, image -->
        <!-- ... -->
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Cập nhật</button>
        <a href="{{ route('admin.categories.index') }}" class="ml-4 px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Hủy</a>
    </div>
</form>
@endsection
