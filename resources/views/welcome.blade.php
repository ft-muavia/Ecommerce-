@extends('layouts.shop-layout')

@section('content')
    {{-- Hero Section --}}
    <section class="bg-gray-900 text-white py-20 px-6">
        <div class="max-w-7xl mx-auto flex flex-col items-center text-center">
            <span class="bg-red-500 text-white text-xs font-semibold px-4 py-1 rounded-full mb-6">
                Best Deals Online
            </span>
            <h1 class="text-5xl font-bold mb-4 leading-tight">
                Apni Pasand Ki <br>
                <span class="text-red-500">Shopping Karo</span>
            </h1>
            <p class="text-gray-400 text-lg mb-8 max-w-xl">
                Quality products, best prices, fast delivery — sab kuch ek jagah pe
            </p>
            <div class="flex gap-4">
                <a href="{{ route('products.index') }}"
                    class="bg-red-500 hover:bg-red-600 text-white px-8 py-4 rounded-full font-bold text-lg transition">
                    Shop Now →
                </a>
                @guest
                    <a href="{{ route('register') }}"
                        class="border border-gray-600 hover:border-white text-gray-300 hover:text-white px-8 py-4 rounded-full font-bold text-lg transition">
                        Register Karo
                    </a>
                @endguest
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section class="max-w-7xl mx-auto px-6 py-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Categories</h2>
        <div class="flex gap-3 flex-wrap">
            <a href="{{ route('products.index') }}"
                class="bg-red-500 text-white px-5 py-2 rounded-full text-sm font-semibold">
                All Products
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('products.index') }}?category={{ $category->id }}"
                    class="bg-white border border-gray-200 hover:border-red-400 hover:text-red-500 text-gray-600 px-5 py-2 rounded-full text-sm font-semibold transition">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </section>

    {{-- Featured Products --}}
    <section class="max-w-7xl mx-auto px-6 pb-16">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Featured Products</h2>
            <a href="{{ route('products.index') }}" class="text-red-500 hover:text-red-600 text-sm font-semibold">
                Sab dekhein →
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div
                    class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition overflow-hidden group">

                    <div class="h-48 bg-gray-50 overflow-hidden">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div class="p-4">
                        <span class="text-xs font-medium text-red-500 bg-red-50 px-2 py-1 rounded-full">
                            {{ $product->category->name ?? 'Uncategorized' }}
                        </span>
                        <h3 class="font-semibold text-gray-900 mt-2 mb-1">{{ $product->name }}</h3>
                        <p class="text-xs text-gray-400 mb-3 line-clamp-2">{{ $product->description ?? '' }}</p>

                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-red-500">
                                Rs. {{ number_format($product->price) }}
                            </span>
                            <span class="text-xs text-gray-400">Stock: {{ $product->stock }}</span>
                        </div>

                        <div class="mt-3">
                            @auth
                                <button onclick="addToCart({{ $product->id }})"
                                    class="w-full bg-gray-900 hover:bg-gray-700 text-white py-2 rounded-xl text-sm font-medium transition">
                                    + Cart mein add karo
                                </button>
                            @else
                                <a href="{{ route('login') }}"
                                    class="block w-full text-center bg-gray-900 hover:bg-gray-700 text-white py-2 rounded-xl text-sm font-medium transition">
                                    Login kar ke add karo
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center py-12 text-gray-400">
                    <p>Abhi koi product nahi hai</p>
                </div>
            @endforelse
        </div>
    </section>
    @endsection