@extends('layouts.shop-layout')
@section('content')
<div class="max-w-5xl mx-auto px-6 py-8">

    <h1 class="text-3xl font-bold text-gray-900 mb-2">Mera Cart</h1>
    <p class="text-gray-500 mb-8">CHeck your selected products</p>

    @if(!$cart || $cart->items->isEmpty())
        <div class="text-center py-24 bg-white rounded-2xl border border-gray-100">
            <div class="text-gray-300 mb-4">
                <svg class="w-20 h-20 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <p class="text-xl font-semibold text-gray-400 mb-2">Empty Cart</p>
            <p class="text-gray-400 text-sm mb-6"></p>
            <a href="{{ route('products.index') }}" 
               class="bg-red-500 hover:bg-red-600 text-white px-8 py-3 rounded-full font-semibold transition">
                Watch Products
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Cart Items --}}
            <div class="lg:col-span-2 space-y-4" id="cart-items">
                @foreach($cart->items as $item)
                <div class="bg-white rounded-2xl border border-gray-100 p-4 flex gap-4 items-center" id="item-{{ $item->id }}">

                    {{-- Image --}}
                    <div class="w-20 h-20 rounded-xl overflow-hidden bg-gray-50 flex-shrink-0">
                        @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" 
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900">{{ $item->product->name }}</h3>
                        <p class="text-sm text-gray-400">{{ $item->product->category->name ?? '' }}</p>
                        <p class="text-red-500 font-bold mt-1">Rs. {{ number_format($item->product->price) }}</p>
                    </div>

                    {{-- Quantity --}}
                    <div class="flex items-center gap-2 bg-gray-50 rounded-xl px-3 py-2">
                        <button onclick="updateQty({{ $item->id }}, {{ $item->quantity - 1 }})"
                                class="w-7 h-7 bg-white rounded-lg border border-gray-200 font-bold text-gray-600 hover:bg-gray-100 transition text-lg leading-none">
                            −
                        </button>
                        <span id="qty-{{ $item->id }}" class="w-8 text-center font-semibold text-gray-900">
                            {{ $item->quantity }}
                        </span>
                        <button onclick="updateQty({{ $item->id }}, {{ $item->quantity + 1 }})"
                                class="w-7 h-7 bg-white rounded-lg border border-gray-200 font-bold text-gray-600 hover:bg-gray-100 transition text-lg leading-none">
                            +
                        </button>
                    </div>

                    {{-- Subtotal --}}
                    <div class="text-right min-w-[80px]">
                        <p class="text-xs text-gray-400">Subtotal</p>
                        <p class="font-bold text-gray-900" id="subtotal-{{ $item->id }}">
                            Rs. {{ number_format($item->quantity * $item->product->price) }}
                        </p>
                    </div>

                    {{-- Remove --}}
                    <button onclick="removeItem({{ $item->id }})"
                            class="w-8 h-8 flex items-center justify-center text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-lg transition">
                        ✕
                    </button>
                </div>
                @endforeach
            </div>

            {{-- Order Summary --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-100 p-6 sticky top-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-6">Order Summary</h2>

                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>Subtotal</span>
                            <span id="cart-total">Rs. {{ number_format($cart->total) }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>Delivery</span>
                            <span class="text-green-500">Free</span>
                        </div>
                        <div class="border-t border-gray-100 pt-3 flex justify-between font-bold text-gray-900">
                            <span>Total</span>
                            <span id="cart-total-final">Rs. {{ number_format($cart->total) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('orders.checkout') }}"
                       class="block w-full bg-red-500 hover:bg-red-600 text-white text-center py-4 rounded-xl font-semibold transition">
                        Checkout karo →
                    </a>

                    <a href="{{ route('products.index') }}" 
                       class="block w-full text-center text-gray-400 hover:text-gray-600 text-sm mt-4 transition">
                        ← Shopping jaari rakho
                    </a>
                </div>
            </div>

        </div>
    @endif
</div>

<script>
const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

async function updateQty(itemId, newQty) {
    const res = await fetch(`/cart/update/${itemId}`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token
        },
        body: JSON.stringify({ quantity: newQty })
    });
    const data = await res.json();

    if (newQty < 1) {
        document.getElementById(`item-${itemId}`).remove();
    } else {
        document.getElementById(`qty-${itemId}`).textContent = newQty;
    }

    const total = 'Rs. ' + Number(data.total).toLocaleString();
    document.getElementById('cart-total').textContent = total;
    document.getElementById('cart-total-final').textContent = total;

    const badge = document.getElementById('cart-count');
    if (badge) badge.textContent = data.count;
}

async function removeItem(itemId) {
    const res = await fetch(`/cart/remove/${itemId}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': token }
    });
    const data = await res.json();

    document.getElementById(`item-${itemId}`).remove();

    const total = 'Rs. ' + Number(data.total).toLocaleString();
    document.getElementById('cart-total').textContent = total;
    document.getElementById('cart-total-final').textContent = total;

    const badge = document.getElementById('cart-count');
    if (badge) badge.textContent = data.count;
}
</script>
@endsection