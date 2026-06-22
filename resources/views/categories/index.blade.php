@extends('layouts.shop-layout')
@section('content')
<div class="max-w-4xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Categories</h1>
        <a href="{{ route('categories.create') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded">
            Add Category
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border-collapse border">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2 text-left">Name</th>
                <th class="border px-4 py-2 text-left">Products</th>
                <th class="border px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td class="border px-4 py-2">{{ $category->name }}</td>
                <td class="border px-4 py-2">{{ $category->products->count() }}</td>
                <td class="border px-4 py-2 space-x-2">
                    <a href="{{ route('categories.edit', $category) }}" 
                       class="text-blue-600">Edit</a>
                    <form method="POST" 
                          action="{{ route('categories.destroy', $category) }}" 
                          class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600"
                            onclick="return confirm('Delete karna chahte hain?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="border px-4 py-2 text-center text-gray-400">
                    Koi category nahi mili
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
