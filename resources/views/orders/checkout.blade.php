@extends('layouts.shop-layout')
@section('content')
<div class="max-w-5xl mx-auto px-6 py-8">

    <h1 class="text-3xl font-bold text-gray-900 mb-2">Checkout</h1>
    <p class="text-gray-500 mb-8">Delivery details fill karo</p>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Form --}}
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('orders.store') }}" class="space-y-5">
                @csrf

                <div class="bg-white rounded-2xl border border-gray-100 p-6 space-y-5">
                    <h2 class="text-lg font-bold text-gray-900">Delivery Information</h2>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input type="text" name="name"
                                   value="{{ old('name', auth()->user()->name) }}"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-300">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <input type="text" name="phone"
                                   value="{{ old('phone') }}"
                                   placeholder="03XX-XXXXXXX"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-300">
                            @error('phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">City</label>
                        <input type="text" name="city"
                               value="{{ old('city') }}"
                               placeholder="Lahore, Karachi, Islamabad..."
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-300">
                        @error('city')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Address</label>
                        <textarea name="address" rows="3"
                                  placeholder="Ghar/dukan ka pura address..."
                                  class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-300">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Payment --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Payment Method</h2>
                    <div class="flex items-center gap-3 bg-green-50 border border-green-200 rounded-xl px-4 py-3">
                        <div class="w-5 h-5 rounded-full border-4 border-green-500"></div>
                        <div>
                            <p class="font-semibold text-green-800 text-sm">Cash on Delivery (COD)</p>
                            <p class="text-xs text-green-600">Delivery par payment karo</p>
                        </div>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-red-500 hover:bg-red-600 text-white py-4 rounded-xl font-bold text-lg transition">
                    Order Place Karo →
                </button>
            </form>
        </div>

        {{-- Order Summary --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-100 p-6 sticky top-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Order Summary</h2>

                <div class="space-y-3 mb-4">
                    @foreach($cart->items as $item)
                    <div class="flex gap-3 items-center">
                        <div class="w-12 h-12 rounded-lg bg-gray-50 overflow-hidden flex-shrink-0">
                            @if($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300 text-xs">IMG</div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">{{ $item->product->name }}</p>
                            <p class="text-xs text-gray-400">Qty: {{ $item->quantity }}</p>
                        </div>
                        <p class="text-sm font-semibold text-gray-900">
                            Rs. {{ number_format($item->quantity * $item->product->price) }}
                        </p>
                    </div>
                    @endforeach
                </div>

                <div class="border-t border-gray-100 pt-4 space-y-2">
                    <div class="flex justify-between text-sm text-gray-500">
                        <span>Subtotal</span>
                        <span>Rs. {{ number_format($cart->total) }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-500">
                        <span>Delivery</span>
                        <span class="text-green-500">Free</span>
                    </div>
                    <div class="flex justify-between font-bold text-gray-900 pt-2 border-t border-gray-100">
                        <span>Total</span>
                        <span class="text-red-500">Rs. {{ number_format($cart->total) }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection