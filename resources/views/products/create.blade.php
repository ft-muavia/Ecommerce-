@extends('layouts.shop-layout')
@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-xl shadow">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Naya Product Add Karo</h1>
        <a href="{{ route('products.index') }}" 
           class="bg-gray-200 text-gray-700 px-4 py-2 rounded">
            Back
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('products.store') }}" 
          enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Name</label>
            <input type="text" name="name" 
                   class="w-full border rounded px-3 py-2"
                   value="{{ old('name') }}">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Category</label>
            <select name="category_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Category select karo --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" rows="4"
                      class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Price (Rs.)</label>
                <input type="number" step="0.01" name="price"
                       class="w-full border rounded px-3 py-2"
                       value="{{ old('price') }}">
                @error('price')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Stock</label>
                <input type="number" name="stock"
                       class="w-full border rounded px-3 py-2"
                       value="{{ old('stock') }}">
                @error('stock')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Image</label>
            <input type="file" name="image" accept="image/*"
                   class="w-full border rounded px-3 py-2">
            @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div id="preview-box" class="hidden">
            <label class="block text-sm font-medium mb-1">Preview</label>
            <img id="image-preview" class="w-32 h-32 object-cover rounded border">
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded">
                Save Product
            </button>
            <a href="{{ route('products.index') }}" 
               class="bg-gray-200 text-gray-700 px-6 py-2 rounded">
                Cancel
            </a>
        </div>

    </form>
</div>

<script>
    document.querySelector('input[name="image"]').addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image-preview').src = e.target.result;
                document.getElementById('preview-box').classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection