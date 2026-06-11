<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PetHub Shop</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:#f8fafc;
}

.active-nav{
    color:#ff7a00;
    border-bottom:2px solid #ff7a00;
}

.product-card{
    transition:.3s;
}

.product-card:hover{
    transform:translateY(-6px);
}

.rating{
    color:#fbbf24;
}
</style>

</head>

<body>

<!-- ================= NAVBAR ================= -->

<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <h1 class="text-3xl font-bold">
            <span class="text-black">Pet</span><span class="text-orange-500">Hub</span>
        </h1>

        <nav class="hidden md:flex gap-8 font-medium">

            <a href="{{ route('home') }}">Home</a>

            <a href="{{ route('pets') }}">Pets</a>

            <a href="{{ route('shop') }}" class="active-nav pb-1">
                Shop
            </a>

            <a href="{{ route('services') }}">Services</a>

            <a href="{{ route('contact') }}">Contact</a>

        </nav>

        <div class="flex gap-3">

            <a href="{{ route('auth.login') }}"
               class="border border-orange-500 px-5 py-2 rounded-lg hover:bg-orange-50">
                Login
            </a>

            <a href="{{ route('auth.register') }}"
               class="bg-orange-500 text-white px-5 py-2 rounded-lg hover:bg-orange-600">
                Sign Up
            </a>

        </div>

    </div>
</header>

<!-- ================= HERO ================= -->

<section class="bg-[#fdf3e8]">

    <div class="max-w-7xl mx-auto px-6 py-12">

        <div class="grid md:grid-cols-2 gap-10 items-center">

            <div>

                <h2 class="text-5xl font-bold text-slate-900 mb-4">
                    Shop for Your Pets
                </h2>

                <p class="text-gray-600 text-lg mb-6">
                    Quality products for a happy and healthy pet.
                </p>

                <div class="relative max-w-md">

                    <input
                        type="text"
                        placeholder="Search products..."
                        class="w-full bg-white rounded-lg px-4 py-3 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-400">

                </div>

            </div>

            <div>

                <img
                    src="{{ asset('pets_images/shop-banner.png') }}"
                    alt="Pet Products"
                    class="w-full max-h-[260px] object-contain">

            </div>

        </div>

    </div>

</section>

<!-- ================= SHOP ================= -->

<section class="max-w-7xl mx-auto px-6 py-10">

    <div class="grid lg:grid-cols-4 gap-8">

        <!-- SIDEBAR -->

        <div class="bg-white p-6 rounded-xl shadow-sm h-fit">

            <h3 class="font-bold text-xl mb-5">
                Categories
            </h3>

            <div class="space-y-3 text-gray-700">

                <label class="block">
                    <input type="checkbox"> Food
                </label>

                <label class="block">
                    <input type="checkbox"> Toys
                </label>

                <label class="block">
                    <input type="checkbox"> Accessories
                </label>

                <label class="block">
                    <input type="checkbox"> Grooming
                </label>

                <label class="block">
                    <input type="checkbox"> Beds
                </label>

            </div>

            <hr class="my-5">

            <h4 class="font-semibold mb-3">
                Price Range
            </h4>

            <input
                type="range"
                min="0"
                max="500"
                class="w-full accent-orange-500">

            <div class="flex justify-between text-sm text-gray-500 mt-2">
                <span>RM0</span>
                <span>RM500+</span>
            </div>

            <hr class="my-5">

            <h4 class="font-semibold mb-3">
                Brands
            </h4>

            <div class="space-y-2 text-gray-700">

                <label class="block">
                    <input type="checkbox"> Royal Canin
                </label>

                <label class="block">
                    <input type="checkbox"> Kong
                </label>

                <label class="block">
                    <input type="checkbox"> Whiskas
                </label>

                <label class="block">
                    <input type="checkbox"> PetSafe
                </label>

            </div>

            <button
                class="mt-6 w-full border border-orange-500 text-orange-500 py-2 rounded-lg hover:bg-orange-50">
                Clear Filters
            </button>

        </div>

        <!-- PRODUCT SECTION -->

        <div class="lg:col-span-3">

            <!-- TOP BAR -->

            <div class="flex flex-col md:flex-row justify-between gap-4 mb-6">

                <input
                    type="text"
                    placeholder="Search products..."
                    class="border rounded-lg px-4 py-2 w-full md:w-72">

                <select class="border rounded-lg px-4 py-2 w-full md:w-48">

                    <option>Most Popular</option>
                    <option>Price Low - High</option>
                    <option>Price High - Low</option>

                </select>

            </div>

            <!-- PRODUCT GRID -->

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- CARD TEMPLATE -->

                @php
                $products = [
                    ['product1.jpg','Royal Canin Puppy Food','RM 89.90'],
                    ['product2.jpg','Rope Dog Toy','RM 29.90'],
                    ['product3.jpg','Pet Bed','RM 119.90'],
                    ['product4.jpg','Cat Tree Tower','RM 199.00'],
                    ['product5.jpg','Pet Water Fountain','RM 79.90'],
                    ['product6.jpg','Dental Treats','RM 65.90'],
                    ['product7.jpg','Grooming Brush','RM 39.90'],
                    ['product8.jpg','Dog Harness','RM 49.90'],
                ];
                @endphp

                @foreach($products as $product)

                <div class="product-card bg-white rounded-xl shadow-sm overflow-hidden">

                    <img
                        src="{{ asset('pets_images/'.$product[0]) }}"
                        class="w-full h-52 object-cover">

                    <div class="p-4">

                        <h4 class="font-semibold text-lg">
                            {{ $product[1] }}
                        </h4>

                        <p class="text-orange-500 font-bold mt-2">
                            {{ $product[2] }}
                        </p>

                        <div class="rating mt-2">
                            ★★★★★
                        </div>

                        <button
                            class="mt-4 w-full bg-orange-500 text-white py-2 rounded-lg hover:bg-orange-600">

                            Add to Cart

                        </button>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

    </div>

</section>

<!-- ================= FEATURES ================= -->

<section class="max-w-7xl mx-auto px-6 pb-10">

    <div class="grid md:grid-cols-3 gap-5">

        <div class="bg-white rounded-xl p-5 text-center shadow-sm">
            🚚
            <h4 class="font-semibold mt-2">Fast Delivery</h4>
            <p class="text-sm text-gray-500">
                Delivery across Malaysia.
            </p>
        </div>

        <div class="bg-white rounded-xl p-5 text-center shadow-sm">
            🛡️
            <h4 class="font-semibold mt-2">Quality Products</h4>
            <p class="text-sm text-gray-500">
                Trusted pet brands only.
            </p>
        </div>

        <div class="bg-white rounded-xl p-5 text-center shadow-sm">
            💬
            <h4 class="font-semibold mt-2">Customer Support</h4>
            <p class="text-sm text-gray-500">
                Friendly support team.
            </p>
        </div>

    </div>

</section>

<!-- ================= FOOTER ================= -->

<footer class="bg-white border-t py-6">

    <div class="max-w-7xl mx-auto text-center text-gray-500">

        © 2026 PetHub. All Rights Reserved.

    </div>

</footer>

</body>
</html>