@extends('layouts.shop-layout')
@section('content')
<div class="max-w-2xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Nayi category banao</h1>

    <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium">Name</label>
            <input type="text" name="name" id="name"
                   class="w-full border rounded px-3 py-2"
                   value="{{ old('name') }}">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" 
                class="bg-blue-600 text-white px-4 py-2 rounded">
            Save category
        </button>
    </form>
</div>
@endsection