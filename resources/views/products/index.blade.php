@extends('layouts.shop-layout')


@section('content')
    <div class="max-w-7xl mx-auto px-6 py-8">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Products</h1>
                <p class="text-gray-500 mt-1">Hamare sare products dekhein</p>
            </div>
            <a href="{{ route('products.create') }}"
                class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-full font-semibold transition">
                Add New Product
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        {{-- Products Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div
                    class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition overflow-hidden">

                    {{-- Image --}}
                    <div class="h-48 bg-gray-50 flex items-center justify-center overflow-hidden">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-gray-300 text-center">
                                <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-sm mt-1">No image</p>
                            </div>
                        @endif
                    </div>

                    {{-- Body --}}
                    <div class="p-4">
                        <span class="text-xs font-medium text-red-500 bg-red-50 px-2 py-1 rounded-full">
                            {{ $product->category->name ?? 'Uncategorized' }}
                        </span>
                        <h3 class="font-semibold text-gray-900 mt-2 mb-1">{{ $product->name }}</h3>
                        <p class="text-xs text-gray-400 mb-3">Stock: {{ $product->stock }}</p>

                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-red-500">Rs. {{ number_format($product->price) }}</span>
                        </div>

                        {{-- Buttons --}}
                        <div class="mt-4 flex gap-2">
                            <button onclick="addToCart({{ $product->id }})"
                                class="flex-1 bg-gray-900 hover:bg-gray-700 text-white py-2 rounded-xl text-sm font-medium transition">
                                + Cart
                            </button>
                            <a href="{{ route('products.edit', $product) }}"
                                class="px-3 py-2 border border-gray-200 rounded-xl text-gray-500 hover:bg-gray-50 text-sm transition">
                                ✏️
                            </a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete karna chahte hain?')"
                                    class="px-3 py-2 border border-red-100 rounded-xl text-red-400 hover:bg-red-50 text-sm transition">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center py-20 text-gray-400">
                    <p class="text-xl mb-4">Koi product nahi mila</p>
                    <a href="{{ route('products.create') }}" class="text-red-500 underline">Pehla product add karo</a>
                </div>
            @endforelse
        </div>

    </div>

    <script>
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        async function addToCart(productId) {
            const res = await fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    product_id: productId
                })
            });
            const data = await res.json();
            alert(data.message);
            const badge = document.getElementById('cart-count');
            if (badge) badge.textContent = data.count;
        }
    </script>
@endsection
