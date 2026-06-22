<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ShopEase')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">

    <nav class="bg-gray-900 sticky top-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-white font-bold text-2xl tracking-wide">
                Shop<span class="text-red-500">Ease</span>
            </a>
            <div class="flex items-center gap-6">
                <a href="/" class="text-gray-300 hover:text-white text-sm transition">Home</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="text-gray-300 hover:text-white text-sm transition">
                        Dashboard
                    </a>
                @endauth
                <a href="{{ route('products.index') }}"
                    class="text-gray-300 hover:text-white text-sm transition">Products</a>
                <a href="{{ route('categories.index') }}"
                    class="text-gray-300 hover:text-white text-sm transition">Categories</a>
                @auth
                    <a href="{{ route('orders.history') }}"
                        class="text-gray-300 hover:text-white text-sm transition">Orders</a>
                    <a href="{{ route('cart.index') }}"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-full text-sm font-semibold transition">
                        🛒 Cart
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-300 hover:text-white text-sm transition">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white text-sm transition">Login</a>
                    <a href="{{ route('register') }}"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-full text-sm font-semibold transition">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-gray-900 text-gray-400 py-10 px-6 text-center mt-12">
        <p class="text-white font-bold text-xl mb-2">Shop<span class="text-red-500">Ease</span></p>
        <p class="text-sm">Quality products at the best prices</p>
        <p class="text-xs mt-4">© {{ date('Y') }} ShopEase. All rights reserved.</p>
    </footer>

    <script>
        @auth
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
        }
        @endauth
    </script>

</body>

</html>
