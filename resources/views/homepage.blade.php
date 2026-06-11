<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PetHub</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body { font-family: 'Poppins', sans-serif; background:#f8fafc; }
    .text-orange { color:#ff7a00; }
    .bg-orange { background:#ff7a00; }
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<header class="flex justify-between items-center px-12 py-5 bg-white shadow-sm">

    <h1 class="font-bold text-xl">
        <span class="text-orange">Pet</span>Hub
    </h1>

    <nav class="space-x-8 text-gray-600 font-medium">
        <a href="{{ route('home') }}" class="text-orange border-b-2 border-orange">Home</a>
        <a href="/pets">Pets</a>
        <a href="{{ route('shop') }}">Shop</a>
        <a href="{{ route('services') }}">Services</a>
        <a href="{{ route('contact') }}">Contact</a>

    </nav>

    <div class="flex gap-3">
            <input type="text" placeholder="Search pets, products..."
            class="bg-gray-100 px-4 py-2 rounded-full text-sm outline-none">

        <i class="fa fa-shopping-cart text-lg"></i>

            <a href="{{ route('auth.login') }}"
               class="border border-orange-500 px-5 py-2 rounded-lg hover:bg-orange-50">
                Login
            </a>

            <a href="{{ route('auth.register') }}"
               class="bg-orange-500 text-white px-5 py-2 rounded-lg hover:bg-orange-600">
                Sign Up
            </a>

</header>


<!-- ================= HERO ================= -->
<section class="px-12 py-16 flex items-center justify-between">

    <div class="max-w-xl">
        <p class="text-sm mb-2 text-orange">❤️ Trusted by pet lovers</p>

        <h1 class="text-5xl font-extrabold leading-tight">
            Everything Your <br>
            <span class="text-orange">Pets Love,</span><br>
            Simplified.
        </h1>

        <p class="text-gray-500 mt-4">
            Adopt, shop and care for your pets with love and trust.
        </p>

        <button class="mt-6 bg-orange text-white px-8 py-3 rounded-xl font-bold">
            🐾 Adopt a Pet
        </button>

        <p class="mt-3 text-sm text-gray-500">
            👥 Over <span class="text-orange font-bold">500+</span> pets waiting for a home
        </p>
    </div>

    <img src="{{ asset('img/homepage/welcome.jpg') }}"
         class="w-[420px]">

</section>


<!-- ================= EXPLORE ================= -->
<section class="px-12 py-10 text-center">

    <h2 class="text-2xl font-bold">Explore Categories</h2>
    <p class="text-gray-500 text-sm mb-8">
        Find everything you need for your furry friends.
    </p>

    <div class="grid grid-cols-3 gap-6">

        <!-- PETS -->
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-left flex gap-4 items-center">

            <div class="w-14 h-14 bg-orange-100 flex items-center justify-center rounded-full text-orange text-xl">
                <i class="fa fa-paw"></i>
            </div>

            <div>
                <h3 class="font-semibold">Pets</h3>
                <p class="text-sm text-gray-500">Adopt or browse pets</p>
                <a href="#" class="text-orange text-sm font-medium">View All →</a>
            </div>

        </div>

        <!-- SERVICES -->
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-left flex gap-4 items-center">

            <div class="w-14 h-14 bg-blue-100 flex items-center justify-center rounded-full text-blue-500 text-xl">
                <i class="fa fa-bell"></i>
            </div>

            <div>
                <h3 class="font-semibold">Services</h3>
                <p class="text-sm text-gray-500">Grooming, vet & more</p>
                <a href="#" class="text-orange text-sm font-medium">View All →</a>
            </div>

        </div>

        <!-- SHOP -->
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-left flex gap-4 items-center">

            <div class="w-14 h-14 bg-purple-100 flex items-center justify-center rounded-full text-purple-500 text-xl">
                <i class="fa fa-shopping-bag"></i>
            </div>

            <div>
                <h3 class="font-semibold">Shop</h3>
                <p class="text-sm text-gray-500">Food, toys & accessories</p>
                <a href="#" class="text-orange text-sm font-medium">View All →</a>
            </div>

        </div>

    </div>

</section>


<!-- ================= FEATURED PETS ================= -->
<section class="px-12 py-10">

    <div class="flex justify-between mb-6">
        <h2 class="text-xl font-bold">Featured Pets</h2>
        <a href="#" class="text-orange text-sm">View all pets →</a>
    </div>

    <div class="grid grid-cols-3 gap-6">

        <!-- CARD -->
        <div class="bg-white rounded-xl shadow overflow-hidden">

            <img src="{{ asset('img/homepage/dog.jpg') }}" class="h-40 w-full object-cover">

            <div class="p-4">
                <h3 class="font-semibold">Buddy</h3>
                <p class="text-sm text-gray-500">Golden Retriever</p>
                <p class="text-orange text-sm mt-1">Adoption</p>
            </div>

        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <img src="{{ asset('img/homepage/cat.jpg') }}" class="h-40 w-full object-cover">

            <div class="p-4">
                <h3 class="font-semibold">Luna</h3>
                <p class="text-sm text-gray-500">Persian Cat</p>
                <p class="text-orange text-sm mt-1">Adoption</p>
            </div>

        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <img src="{{ asset('img/homepage/rabbit.jpg') }}" class="h-40 w-full object-cover">

            <div class="p-4">
                <h3 class="font-semibold">Coco</h3>
                <p class="text-sm text-gray-500">Rabbit</p>
                <p class="text-orange text-sm mt-1">Adoption</p>
            </div>

        </div>

    </div>

</section>


<!-- ================= WHY CHOOSE ================= -->
<section class="px-12 py-12">

    <div class="bg-white rounded-xl p-6 grid grid-cols-3 text-center shadow">

        <div>
            <i class="fa fa-shield text-2xl text-orange mb-2"></i>
            <h3 class="font-semibold">Verified & Trusted</h3>
            <p class="text-sm text-gray-500">All sellers verified</p>
        </div>

        <div>
            <i class="fa fa-heart text-2xl text-pink-500 mb-2"></i>
            <h3 class="font-semibold">Healthy & Safe</h3>
            <p class="text-sm text-gray-500">Vaccinated pets</p>
        </div>

        <div>
            <i class="fa fa-lock text-2xl text-green-500 mb-2"></i>
            <h3 class="font-semibold">Secure Payments</h3>
            <p class="text-sm text-gray-500">100% protection</p>
        </div>

    </div>

</section>

</body>
</html>