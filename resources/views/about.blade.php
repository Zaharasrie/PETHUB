<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>About PetHub</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>

body{
    font-family:'Poppins',sans-serif;
    background:#fafafa;
}

/* Organization Chart */

.org-chart{
    position:relative;
}

.vertical-line{
    width:3px;
    height:60px;
    background:#d1d5db;
    margin:auto;
}

.horizontal-line{
    height:3px;
    background:#d1d5db;
    width:75%;
    margin:auto;
}

.member-line{
    width:3px;
    height:40px;
    background:#d1d5db;
    margin:auto;
}

.orange{
    color:#ff7a00;
}

.orange-bg{
    background:#ff7a00;
}

.hero-bg{
    background:linear-gradient(
    135deg,
    #fff8f2,
    #ffffff
    );
}

.card-hover{
    transition:.3s;
}

.card-hover:hover{
    transform:translateY(-6px);
}

</style>
</head>

<body>

<!-- NAVBAR -->

<header class="bg-white shadow-sm sticky top-0 z-50">

<div class="max-w-7xl mx-auto px-8 py-5 flex justify-between items-center">

    <div class="flex items-center gap-3">

        <i class="fa-solid fa-paw text-3xl orange"></i>

        <h1 class="font-extrabold text-2xl">
            Pet<span class="orange">Hub</span>
        </h1>

    </div>

    <nav class="hidden md:flex gap-8 font-medium text-gray-600">

        <a href="{{ route('home') }}">Home</a>

        <a href="{{ route('pets') }}">Pets</a>

        <a href="{{ route('shop') }}">Shop</a>

        <a href="{{ route('services') }}">Services</a>

        <a href="{{ route('about') }}"
           class="orange border-b-2 border-orange-500">
            About
        </a>

        <a href="{{ route('contact') }}">Contact</a>

    </nav>

    <div class="flex gap-3">

        <a href="{{ route('auth.login') }}"
           class="border px-5 py-2 rounded-lg">
            Login
        </a>

        <a href="{{ route('auth.register') }}"
           class="orange-bg text-white px-5 py-2 rounded-lg">
            Sign Up
        </a>

    </div>

</div>

</header>

<!-- HERO -->

<section class="hero-bg py-20">

<div class="max-w-7xl mx-auto px-8">

<div class="grid lg:grid-cols-2 gap-14 items-center">

    <div>

        <p class="uppercase font-semibold orange mb-4">
            About PetHub
        </p>

        <h1 class="text-5xl lg:text-6xl font-extrabold leading-tight text-slate-900">

            Built on Love,
            <span class="orange">
                Dedicated
            </span>
            to Pets.

        </h1>

        <p class="mt-6 text-gray-600 text-lg leading-relaxed">

            PetHub is a pet adoption and management platform
            designed to connect pet lovers with trusted
            adoption opportunities, pet products,
            and essential pet care services.

        </p>

        <div class="grid grid-cols-3 gap-6 mt-10">

            <div>

                <div class="w-14 h-14 rounded-full bg-orange-100 flex items-center justify-center">

                    <i class="fa-regular fa-heart orange text-xl"></i>

                </div>

                <h4 class="font-semibold mt-3">
                    Love & Care
                </h4>

            </div>

            <div>

                <div class="w-14 h-14 rounded-full bg-orange-100 flex items-center justify-center">

                    <i class="fa-solid fa-shield orange text-xl"></i>

                </div>

                <h4 class="font-semibold mt-3">
                    Trust & Safety
                </h4>

            </div>

            <div>

                <div class="w-14 h-14 rounded-full bg-orange-100 flex items-center justify-center">

                    <i class="fa-solid fa-users orange text-xl"></i>

                </div>

                <h4 class="font-semibold mt-3">
                    Community
                </h4>

            </div>

        </div>

    </div>

    <div>

        <img
        src="{{ asset('img/about/about-pets.png') }}"
        alt="About PetHub"
        class="rounded-3xl shadow-xl w-full">

    </div>

</div>

</div>

</section>

<!-- MISSION -->

<section class="py-20 bg-white">

<div class="max-w-6xl mx-auto px-8">

<h2 class="text-4xl font-bold text-center mb-12">

    Our Mission

</h2>

<div class="bg-orange-50 rounded-3xl p-10 shadow-sm">

    <div class="flex flex-col md:flex-row items-center gap-8">

        <div class="w-24 h-24 rounded-full bg-white flex items-center justify-center shadow">

            <i class="fa-solid fa-bullseye orange text-4xl"></i>

        </div>

        <p class="text-lg text-gray-700 leading-relaxed">

            To provide a trusted and user-friendly platform
            that simplifies pet adoption,
            supports responsible pet ownership,
            and promotes animal welfare
            through technology.

        </p>

    </div>

</div>

</div>

</section>

<!-- VALUES -->

<section class="py-20 bg-gray-50">

<div class="max-w-7xl mx-auto px-8">

<h2 class="text-4xl font-bold text-center mb-14">

    Our Core Values

</h2>

<div class="grid md:grid-cols-4 gap-8">

<div class="bg-white rounded-3xl p-8 shadow-sm text-center card-hover">

<i class="fa-solid fa-paw text-4xl orange"></i>

<h3 class="font-bold mt-5">
Compassion
</h3>

<p class="text-gray-500 text-sm mt-2">
We care deeply about every pet.
</p>

</div>

<div class="bg-white rounded-3xl p-8 shadow-sm text-center card-hover">

<i class="fa-solid fa-shield text-4xl text-green-500"></i>

<h3 class="font-bold mt-5">
Integrity
</h3>

<p class="text-gray-500 text-sm mt-2">
Honesty and transparency.
</p>

</div>

<div class="bg-white rounded-3xl p-8 shadow-sm text-center card-hover">

<i class="fa-solid fa-users text-4xl text-blue-500"></i>

<h3 class="font-bold mt-5">
Responsibility
</h3>

<p class="text-gray-500 text-sm mt-2">
Encouraging responsible ownership.
</p>

</div>

<div class="bg-white rounded-3xl p-8 shadow-sm text-center card-hover">

<i class="fa-solid fa-star text-4xl text-yellow-500"></i>

<h3 class="font-bold mt-5">
Excellence
</h3>

<p class="text-gray-500 text-sm mt-2">
Delivering quality experiences.
</p>

</div>

</div>

</div>

</section>

<!-- ORGANIZATION CHART -->

<section class="py-24 bg-white">

<div class="max-w-7xl mx-auto px-8">

<h2 class="text-4xl font-bold text-center mb-4">

    Project Organization Chart

</h2>

<p class="text-center text-gray-500 mb-16">

CSC577 Project Team Structure

</p>

<div class="org-chart">

<div class="flex justify-center">

<div class="bg-orange-50 border border-orange-200 rounded-3xl p-8 w-80 text-center shadow">

    <i class="fa-solid fa-user-tie text-4xl orange"></i>

    <h3 class="font-bold text-xl mt-4">
        Team Leader
    </h3>

    <p class="text-gray-700 mt-2">
        FATIMATUZZAHARA
    </p>

</div>

</div>

<div class="vertical-line"></div>

<div class="horizontal-line"></div>

<div class="grid md:grid-cols-3 gap-8 mt-0">

    <div>

        <div class="member-line"></div>

        <div class="bg-blue-50 border rounded-3xl p-6 text-center shadow">

            <i class="fa-solid fa-chart-line text-4xl text-blue-500"></i>

            <h4 class="font-bold mt-4">
                Software Requirement Analyst
            </h4>

            <p class="mt-2 text-gray-600">
                NOOR HAMIZAH
            </p>

        </div>

    </div>

    <div>

        <div class="member-line"></div>

        <div class="bg-green-50 border rounded-3xl p-6 text-center shadow">

            <i class="fa-solid fa-code text-4xl text-green-500"></i>

            <h4 class="font-bold mt-4">
                Software Developer
            </h4>

            <p class="mt-2 text-gray-600">
                NURUL FAIZAH
            </p>

        </div>

    </div>

    <div>

        <div class="member-line"></div>

        <div class="bg-purple-50 border rounded-3xl p-6 text-center shadow">

            <i class="fa-solid fa-pen-ruler text-4xl text-purple-500"></i>

            <h4 class="font-bold mt-4">
                Software Designer & Tester
            </h4>

            <p class="mt-2 text-gray-600">
                RADEN MOHD SHAHRIL
            </p>

        </div>

    </div>

</div>

</div>

</div>

</section>

<!-- FOOTER -->

<footer class="bg-slate-950 text-white">

<div class="max-w-7xl mx-auto px-8 py-16">

<div class="grid md:grid-cols-4 gap-10">

<div>

<h3 class="text-3xl font-bold">
Pet<span class="orange">Hub</span>
</h3>

<p class="text-gray-400 mt-4">
Connecting pets with loving homes.
</p>

</div>

<div>

<h4 class="font-semibold mb-4">
Quick Links
</h4>

<ul class="space-y-2 text-gray-400">

<li>Home</li>
<li>Pets</li>
<li>Shop</li>
<li>Services</li>

</ul>

</div>

<div>

<h4 class="font-semibold mb-4">
Support
</h4>

<ul class="space-y-2 text-gray-400">

<li>Help Center</li>
<li>FAQ</li>
<li>Privacy Policy</li>

</ul>

</div>

<div>

<h4 class="font-semibold mb-4">
Newsletter
</h4>

<div class="flex">

<input
type="email"
placeholder="Your email"
class="flex-1 px-4 py-3 rounded-l-lg text-black">

<button
class="orange-bg px-5 rounded-r-lg">
Subscribe
</button>

</div>

</div>

</div>

<div class="border-t border-gray-800 mt-10 pt-6 text-center text-gray-500">

© 2026 PetHub. All Rights Reserved.

</div>

</div>

</footer>

</body>
</html>
```
