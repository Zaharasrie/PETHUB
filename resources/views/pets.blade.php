<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetHub - Pets</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-gray-50">

<!-- ================= NAVBAR ================= -->
<nav class="bg-white shadow-sm">
    <div class="max-w-7xl mx-auto px-8 py-4 flex items-center justify-between">

        <div class="flex items-center gap-2">
            <i class="fa-solid fa-paw text-orange-500 text-3xl"></i>
            <h1 class="text-4xl font-bold">
                Pet<span class="text-orange-500">Hub</span>
            </h1>
        </div>

        <ul class="flex gap-10 font-semibold">
            <li><a href="{{ route('home') }}">Home</a></li>

            <li>
                <a href="{{ route('pets') }}"
                   class="text-orange-500 border-b-2 border-orange-500 pb-1">
                    Pets
                </a>
            </li>

            <li><a href="{{ route('shop') }}">Shop</a></li>
            <li><a href="{{ route('services') }}">Services</a></li>
            <li><a href="{{ route('about') }}">About</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>

        <div class="flex items-center gap-4">

            <div class="relative">
                <input
                    type="text"
                    placeholder="Search pets..."
                    class="bg-gray-100 rounded-full px-5 py-3 w-64">

                <i class="fa-solid fa-magnifying-glass absolute right-4 top-4 text-gray-500"></i>
            </div>

            <div class="relative">
                <i class="fa-solid fa-cart-shopping text-2xl"></i>

                <span
                    class="absolute -top-2 -right-2 bg-orange-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                    2
                </span>
            </div>

            <button class="border border-orange-500 px-5 py-2 rounded-lg">
                Login
            </button>

            <button class="bg-orange-500 text-white px-5 py-2 rounded-lg">
                Sign Up
            </button>

        </div>

    </div>
</nav>

<!-- ================= HERO ================= -->
<section class="bg-orange-50">

    <div class="max-w-7xl mx-auto px-8 py-16 flex items-center justify-between">

        <div>

            <h1 class="text-6xl font-bold leading-tight text-slate-900">
                Find Your
                <br>

                <span class="text-orange-500">
                    New Best Friend
                </span>
            </h1>

            <p class="text-gray-500 text-xl mt-4">
                Browse adorable pets looking for a loving home.
            </p>

        </div>

        <img
            src="{{ asset('pets_images/hero-pets.png') }}"
            class="w-[600px]">

    </div>

</section>

<!-- ================= CONTENT ================= -->
<section class="max-w-7xl mx-auto px-8 py-10">

    <h2 class="text-5xl font-bold mb-6">
        Browse Pets
    </h2>

    <!-- TOP FILTER BAR -->
    <div class="flex justify-between items-center mb-8">

        <input
            type="text"
            placeholder="Search pets..."
            class="border rounded-xl px-5 py-3 w-72">

        <div class="flex gap-4">

            <button
                class="border border-orange-500 bg-orange-50 text-orange-500 px-6 py-3 rounded-xl font-semibold">
                <i class="fa-solid fa-border-all"></i>
                All Pets (48)
            </button>

            <button
                class="border px-6 py-3 rounded-xl">
                <i class="fa-solid fa-paw"></i>
                Adoption (30)
            </button>

            <button
                class="border px-6 py-3 rounded-xl text-green-600">
                <i class="fa-solid fa-cart-shopping"></i>
                For Sale (18)
            </button>

        </div>

        <button class="border px-5 py-3 rounded-xl">
            <i class="fa-solid fa-filter"></i>
            Filters
        </button>

    </div>

    <div class="grid grid-cols-4 gap-6">

        <!-- SIDEBAR -->
        <div class="bg-white p-6 rounded-xl shadow h-fit">

            <h3 class="font-bold text-xl mb-4">
                Pet Type
            </h3>

            <div class="space-y-3">

                <label class="flex justify-between">
                    <span><input type="checkbox"> Dogs</span>
                    <span>(24)</span>
                </label>

                <label class="flex justify-between">
                    <span><input type="checkbox"> Cats</span>
                    <span>(16)</span>
                </label>

                <label class="flex justify-between">
                    <span><input type="checkbox"> Rabbits</span>
                    <span>(8)</span>
                </label>

            </div>

            <hr class="my-6">

            <h3 class="font-bold text-xl mb-4">
                Age
            </h3>

            <div class="space-y-3">

                <label class="flex justify-between">
                    <span><input type="checkbox"> Puppy / Kitten</span>
                    <span>(18)</span>
                </label>

                <label class="flex justify-between">
                    <span><input type="checkbox"> Young</span>
                    <span>(20)</span>
                </label>

                <label class="flex justify-between">
                    <span><input type="checkbox"> Adult</span>
                    <span>(10)</span>
                </label>

            </div>

            <hr class="my-6">

            <h3 class="font-bold text-xl mb-4">
                Gender
            </h3>

            <div class="space-y-3">

                <label class="flex justify-between">
                    <span><input type="checkbox"> Male</span>
                    <span>(27)</span>
                </label>

                <label class="flex justify-between">
                    <span><input type="checkbox"> Female</span>
                    <span>(18)</span>
                </label>

                <label class="flex justify-between">
                    <span><input type="checkbox"> Unknown</span>
                    <span>(9)</span>
                </label>

            </div>

            <button
                class="w-full border border-orange-500 text-orange-500 rounded-xl py-3 mt-8">
                Clear Filters
            </button>

        </div>

        <!-- PET GRID -->
        <div class="col-span-3">

            <div class="grid grid-cols-4 gap-6">


                @foreach($pets as $pet)

<div class="bg-white rounded-xl shadow overflow-hidden">

    <div class="relative">

        <img
    src="{{ $pet->avatar_profile ?? 'https://via.placeholder.com/300x200?text=No+Image' }}"
    alt="{{ $pet->name }}"
    class="w-full h-44 object-cover">

                        <button
                            class="absolute top-3 right-3 bg-white w-10 h-10 rounded-full shadow">

                            <i class="fa-regular fa-heart"></i>

                        </button>

                    </div>

                    <div class="p-4">

                        @if($pet->type == 'adoption')

                            <span
                                class="bg-orange-100 text-orange-500 px-3 py-1 rounded-lg text-sm">
                                Adoption
                            </span>

                        @else

                            <span
                                class="bg-green-100 text-green-600 px-3 py-1 rounded-lg text-sm">
                                For Sale
                            </span>

                        @endif

                        <h3 class="font-bold text-2xl mt-3">
                            {{ $pet->name }}
                        </h3>

                        <p class="text-gray-500">
                            {{ $pet->breed->name ?? 'Unknown Breed' }}
                        </p>

                        <p class="text-gray-400 mt-1">
                            {{ $pet->birth_date }} • {{ $pet->sex }}
                        </p>

                        @if($pet->type == 'sale' || $pet->type == 'For Sale')
    <p class="text-green-600 font-bold mt-3">
        RM {{ number_format($pet->price,2) }}
    </p>
@endif

                        <a href="#"
                           class="text-orange-500 font-semibold block mt-4">
                            View Details →
                        </a>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

    </div>

    <!-- PAGINATION -->
    <div class="flex justify-center gap-3 mt-10">

        <button class="border w-10 h-10 rounded-lg">
            <
        </button>

        <button class="bg-orange-500 text-white w-10 h-10 rounded-lg">
            1
        </button>

        <button class="border w-10 h-10 rounded-lg">
            2
        </button>

        <button class="border w-10 h-10 rounded-lg">
            3
        </button>

        <button class="border w-10 h-10 rounded-lg">
            4
        </button>

        <button class="border w-10 h-10 rounded-lg">
            >
        </button>

    </div>

</section>

</body>
</html>