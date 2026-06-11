<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services | PetHub</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body{
            font-family:'Poppins',sans-serif;
            background:#fafafa;
        }

        .service-card{
            transition:.3s ease;
        }

        .service-card:hover{
            transform:translateY(-5px);
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }

        .feature-divider{
            border-right:1px solid #e5e7eb;
        }

        @media(max-width:1024px){
            .feature-divider{
                border-right:none;
            }
        }
    </style>
</head>
<body class="overflow-x-hidden">

<!-- ================= HEADER ================= -->

<header class="bg-white border-b sticky top-0 z-50">

    <div class="max-w-[1400px] mx-auto px-8 py-5 flex justify-between items-center">

        <div class="flex items-center gap-3">

            <i class="fa-solid fa-paw text-orange-500 text-3xl"></i>

            <h1 class="font-extrabold text-4xl">
                <span class="text-slate-900">Pet</span><span class="text-orange-500">Hub</span>
            </h1>

        </div>

        <nav class="hidden lg:flex gap-12 font-medium text-gray-700">

            <a href="{{ route('home') }}" class="hover:text-orange-500">
                Home
            </a>

            <a href="{{ route('pets') }}" class="hover:text-orange-500">
                Pets
            </a>

            <a href="{{ route('shop') }}" class="hover:text-orange-500">
                Shop
            </a>

            <a href="{{ route('services') }}"
               class="text-orange-500 border-b-2 border-orange-500 pb-1">
                Services
            </a>

            <a href="{{ route('about') }}" class="hover:text-orange-500">
                About
            </a>

            <a href="{{ route('contact') }}" class="hover:text-orange-500">
                Contact
            </a>

        </nav>

        <div class="flex items-center gap-4">

            <div class="hidden md:flex bg-gray-100 rounded-full px-5 py-3 items-center">

                <input
                    type="text"
                    placeholder="Search services..."
                    class="bg-transparent outline-none text-sm w-44">

                <i class="fa-solid fa-magnifying-glass text-gray-500"></i>

            </div>

            <div class="relative">

                <i class="fa-solid fa-cart-shopping text-2xl text-slate-800"></i>

                <span class="absolute -top-2 -right-2 bg-orange-500 text-white text-[10px] w-5 h-5 rounded-full flex items-center justify-center">
                    2
                </span>

            </div>

            <a href="{{ route('auth.login') }}"
               class="border border-gray-300 px-6 py-3 rounded-xl font-medium hover:bg-gray-50">
                Login
            </a>

            <a href="{{ route('auth.register') }}"
               class="bg-orange-500 text-white px-6 py-3 rounded-xl font-medium hover:bg-orange-600">
                Sign Up
            </a>

        </div>

    </div>

</header>

<!-- ================= HERO ================= -->

<section class="bg-[#FCF7F3] overflow-hidden">

    <div class="max-w-[1400px] mx-auto px-12">

        <div class="grid lg:grid-cols-2 items-center min-h-[420px]">

            <div>

                <h1 class="text-6xl lg:text-7xl font-extrabold text-[#0F172A] leading-tight mb-6">
                    Care Beyond Love
                </h1>

                <p class="text-gray-600 text-2xl leading-relaxed max-w-xl">
                    Professional and reliable services to keep
                    your pets happy and healthy.
                </p>

            </div>

            <div class="flex justify-end">

                <img
                    src="{{ asset('img/services/hero_services.png') }}"
                    alt="PetHub Services"
                    class="w-[700px] object-contain">

            </div>

        </div>

    </div>

</section>

<!-- ================= SERVICES ================= -->

<section class="bg-white py-20">

    <div class="max-w-[1200px] mx-auto px-8">

        <div class="text-center mb-14">

            <h2 class="text-5xl font-extrabold text-[#0F172A]">
                Our Services
            </h2>

            <p class="text-gray-500 text-lg mt-3">
                Everything your pet needs, all in one place.
            </p>

        </div>

        <div class="grid lg:grid-cols-3 gap-8">

            <!-- Veterinary -->
            <div class="service-card bg-white border border-gray-200 rounded-3xl p-8 flex items-center gap-6">

                <img src="{{ asset('img/services/VeterinaryCare.png') }}"
                     class="w-24 h-24 object-contain">

                <div>
                    <h3 class="font-bold text-2xl text-[#0F172A] mb-2">
                        Veterinary Care
                    </h3>

                    <p class="text-gray-500">
                        Medical care and wellness
                        for your pet.
                    </p>
                </div>

            </div>

            <!-- Grooming -->
            <div class="service-card bg-white border border-gray-200 rounded-3xl p-8 flex items-center gap-6">

                <img src="{{ asset('img/services/Grooming.png') }}"
                     class="w-24 h-24 object-contain">

                <div>
                    <h3 class="font-bold text-2xl text-[#0F172A] mb-2">
                        Grooming
                    </h3>

                    <p class="text-gray-500">
                        Professional grooming
                        for a clean and happy pet.
                    </p>
                </div>

            </div>

            <!-- Boarding -->
            <div class="service-card bg-white border border-gray-200 rounded-3xl p-8 flex items-center gap-6">

                <img src="{{ asset('img/services/PetBoarding.png') }}"
                     class="w-24 h-24 object-contain">

                <div>
                    <h3 class="font-bold text-2xl text-[#0F172A] mb-2">
                        Pet Boarding
                    </h3>

                    <p class="text-gray-500">
                        Safe and comfortable care
                        while you're away.
                    </p>
                </div>

            </div>

            <!-- Walking -->
            <div class="service-card bg-white border border-gray-200 rounded-3xl p-8 flex items-center gap-6">

                <img src="{{ asset('img/services/DogWalking.png') }}"
                     class="w-24 h-24 object-contain">

                <div>
                    <h3 class="font-bold text-2xl text-[#0F172A] mb-2">
                        Dog Walking
                    </h3>

                    <p class="text-gray-500">
                        Daily exercise and outdoor
                        walks to stay active.
                    </p>
                </div>

            </div>

            <!-- Training -->
            <div class="service-card bg-white border border-gray-200 rounded-3xl p-8 flex items-center gap-6">

                <img src="{{ asset('img/services/Training.png') }}"
                     class="w-24 h-24 object-contain">

                <div>
                    <h3 class="font-bold text-2xl text-[#0F172A] mb-2">
                        Training
                    </h3>

                    <p class="text-gray-500">
                        Behavior training and obedience
                        classes for your pets.
                    </p>
                </div>

            </div>

            <!-- Adoption -->
            <div class="service-card bg-white border border-gray-200 rounded-3xl p-8 flex items-center gap-6">

                <img src="{{ asset('img/services/AdoptionSupport.png') }}"
                     class="w-24 h-24 object-contain">

                <div>
                    <h3 class="font-bold text-2xl text-[#0F172A] mb-2">
                        Adoption Support
                    </h3>

                    <p class="text-gray-500">
                        Helping you find the perfect pet
                        and guide you through adoption.
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= FEATURES ================= -->

<section class="pb-20">

    <div class="max-w-[1400px] mx-auto px-8">

        <div class="bg-[#FCF7F3] rounded-3xl border border-gray-200">

            <div class="grid lg:grid-cols-4">

                <div class="p-8 flex gap-5 feature-divider">

                    <img src="{{ asset('img/services/TrustedProfessionals.png') }}"
                         class="w-14 h-14 object-contain">

                    <div>
                        <h4 class="font-bold text-xl">
                            Trusted Professionals
                        </h4>

                        <p class="text-gray-500 mt-2">
                            Experienced and certified pet care experts.
                        </p>
                    </div>

                </div>

                <div class="p-8 flex gap-5 feature-divider">

                    <img src="{{ asset('img/services/ConvenientReliable.png') }}"
                         class="w-14 h-14 object-contain">

                    <div>
                        <h4 class="font-bold text-xl">
                            Convenient & Reliable
                        </h4>

                        <p class="text-gray-500 mt-2">
                            On-time services that fit your schedule.
                        </p>
                    </div>

                </div>

                <div class="p-8 flex gap-5 feature-divider">

                    <img src="{{ asset('img/services/HappyHealthyPets.png') }}"
                         class="w-14 h-14 object-contain">

                    <div>
                        <h4 class="font-bold text-xl">
                            Happy & Healthy Pets
                        </h4>

                        <p class="text-gray-500 mt-2">
                            We prioritize the well-being of your furry friends.
                        </p>
                    </div>

                </div>

                <div class="p-8 flex gap-5">

                    <img src="{{ asset('img/services/247Support.png') }}"
                         class="w-14 h-14 object-contain">

                    <div>
                        <h4 class="font-bold text-xl">
                            24/7 Support
                        </h4>

                        <p class="text-gray-500 mt-2">
                            We're here to help anytime you need us.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= FOOTER ================= -->

<footer class="bg-[#0F172A] text-white pt-20 pb-10">

    <div class="max-w-[1400px] mx-auto px-8">

        <div class="grid lg:grid-cols-5 gap-12">

            <div>

                <div class="flex items-center gap-3 mb-5">
                    <i class="fa-solid fa-paw text-orange-500 text-3xl"></i>

                    <h2 class="text-3xl font-extrabold">
                        PetHub
                    </h2>
                </div>

                <p class="text-gray-400 leading-relaxed">
                    Pioneering the future of pet lifestyle
                    since 2026. Excellence in every paw-step.
                </p>

            </div>

            <div>
                <h3 class="font-bold mb-5">Quick Links</h3>

                <ul class="space-y-3 text-gray-400">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('pets') }}">Pets</a></li>
                    <li><a href="{{ route('shop') }}">Shop</a></li>
                    <li><a href="{{ route('services') }}">Services</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold mb-5">Support</h3>

                <ul class="space-y-3 text-gray-400">
                    <li>Help Center</li>
                    <li>Order Tracking</li>
                    <li>Shipping Policy</li>
                    <li>Return & Refund</li>
                    <li>Privacy Policy</li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold mb-5">Contact</h3>

                <ul class="space-y-3 text-gray-400">
                    <li>hello@pethub.com</li>
                    <li>+60 12-345 6789</li>
                    <li>123 Pet Street, KL</li>
                </ul>
            </div>

            <div>

                <h3 class="font-bold mb-5">Newsletter</h3>

                <div class="flex">

                    <input
                        type="email"
                        placeholder="Your email"
                        class="w-full px-4 py-3 rounded-l-xl text-black outline-none">

                    <button
                        class="bg-orange-500 px-5 rounded-r-xl hover:bg-orange-600">

                        <i class="fa-solid fa-paper-plane"></i>

                    </button>

                </div>

            </div>

        </div>

        <div class="border-t border-gray-800 mt-16 pt-8 text-center text-gray-500">

            © 2026 PetHub Global. All rights reserved.

        </div>

    </div>

</footer>

</body>
</html>