@extends('layouts.shop-layout')
@section('content')
<div class="max-w-2xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Category edit karo</h1>

    <form method="POST" action="{{ route('categories.update', $category) }}" 
          class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium">Name</label>
            <input type="text" name="name" id="name"
                   class="w-full border rounded px-3 py-2"
                   value="{{ old('name', $category->name) }}">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" 
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                Update
            </button>
            <a href="{{ route('categories.index') }}" 
               class="bg-gray-200 text-gray-700 px-4 py-2 rounded">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
    document.getElementById('name').addEventListener('input', function() {
        document.getElementById('slug').value = this.value
            .toLowerCase()
            .replace(/\s+/g, '-')
            .replace(/[^a-z0-9-]/g, '');
    });
</script>
@endsection
