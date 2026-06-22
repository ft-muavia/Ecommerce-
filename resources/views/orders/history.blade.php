@extends('layouts.shop-layout')
@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">

    <h1 class="text-3xl font-bold text-gray-900 mb-2">Mere Orders</h1>
    <p class="text-gray-500 mb-8">Aap ke saare orders ki history</p>

    @forelse($orders as $order)
    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-4">

        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="font-bold text-gray-900">Order #{{ $order->id }}</p>
                <p class="text-sm text-gray-400">{{ $order->created_at->format('d M Y, h:i A') }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold
                @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                @elseif($order->status == 'processing') bg-blue-100 text-blue-700
                @elseif($order->status == 'shipped') bg-purple-100 text-purple-700
                @elseif($order->status == 'delivered') bg-green-100 text-green-700
                @endif">
                {{ ucfirst($order->status) }}
            </span>
        </div>

        <div class="space-y-2 mb-4">
            @foreach($order->items as $item)
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">{{ $item->product->name }} × {{ $item->quantity }}</span>
                <span class="text-gray-900 font-medium">Rs. {{ number_format($item->quantity * $item->price) }}</span>
            </div>
            @endforeach
        </div>

        <div class="border-t border-gray-100 pt-3 flex justify-between items-center">
            <div class="text-sm text-gray-500">
                <span>{{ $order->city }}</span> •
                <span>Cash on Delivery</span>
            </div>
            <p class="font-bold text-red-500">Rs. {{ number_format($order->total) }}</p>
        </div>

    </div>
    @empty
    <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
        <p class="text-xl text-gray-400 mb-4">Koi order nahi mila</p>
        <a href="{{ route('products.index') }}"
           class="bg-red-500 text-white px-6 py-3 rounded-xl font-semibold">
            Shopping Shuru Karo
        </a>
    </div>
    @endforelse

</div>
@endsection