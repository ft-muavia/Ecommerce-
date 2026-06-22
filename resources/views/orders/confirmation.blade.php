@extends('layouts.shop-layout')
@section('content')
<div class="max-w-2xl mx-auto px-6 py-16 text-center">

    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
    </div>

    <h1 class="text-3xl font-bold text-gray-900 mb-2">Order Place Ho Gaya!</h1>
    <p class="text-gray-500 mb-2">Shukriya! Aap ka order receive ho gaya hai.</p>
    <p class="text-sm text-gray-400 mb-8">Order #{{ $order->id }}</p>

    <div class="bg-white rounded-2xl border border-gray-100 p-6 text-left mb-6">
        <h2 class="font-bold text-gray-900 mb-4">Order Details</h2>

        <div class="space-y-3 mb-4">
            @foreach($order->items as $item)
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $item->product->name }}</p>
                    <p class="text-xs text-gray-400">Qty: {{ $item->quantity }}</p>
                </div>
                <p class="text-sm font-semibold">Rs. {{ number_format($item->quantity * $item->price) }}</p>
            </div>
            @endforeach
        </div>

        <div class="border-t border-gray-100 pt-4 space-y-2">
            <div class="flex justify-between text-sm text-gray-500">
                <span>Delivery Address</span>
                <span class="text-right">{{ $order->city }}, {{ $order->address }}</span>
            </div>
            <div class="flex justify-between text-sm text-gray-500">
                <span>Payment</span>
                <span class="text-green-500">Cash on Delivery</span>
            </div>
            <div class="flex justify-between font-bold text-gray-900 pt-2 border-t border-gray-100">
                <span>Total</span>
                <span class="text-red-500">Rs. {{ number_format($order->total) }}</span>
            </div>
        </div>
    </div>

    <div class="flex gap-4 justify-center">
        <a href="{{ route('orders.history') }}"
           class="bg-gray-900 hover:bg-gray-700 text-white px-6 py-3 rounded-xl font-semibold transition">
            Mere Orders
        </a>
        <a href="{{ route('products.index') }}"
           class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl font-semibold transition">
            Shopping Jaari Rakho
        </a>
    </div>

</div>
@endsection