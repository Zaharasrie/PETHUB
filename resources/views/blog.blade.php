<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Journal - PetHub</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fdfbf9; }
        .text-orange-main { color: #ff7a00; }
        .bg-orange-main { background-color: #ff7a00; }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="overflow-x-hidden">

    <header class="flex justify-between items-center px-12 py-6 bg-white shadow-sm sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <i class="fa-solid fa-paw text-[#1e293b] text-3xl"></i>
            <h1 class="font-extrabold text-2xl tracking-tighter text-[#1e293b]">PETHUB</h1>
        </div>

        <nav class="hidden md:flex space-x-8 font-semibold text-gray-600">
            <a href="{{ route('home') }}" class="hover:text-[#ff7a00]">Home</a>
            <a href="{{ route('about') }}" class="hover:text-[#ff7a00]">About</a>
            <a href="{{ route('shop') }}" class="hover:text-[#ff7a00]">Shop</a>
            <a href="{{ route('services') }}" class="hover:text-[#ff7a00]">Services</a>
            <a href="{{ route('blog') }}" class="text-[#ff7a00] border-b-2 border-[#ff7a00]">Blog</a>
            <a href="{{ route('contact') }}" class="hover:text-[#ff7a00]">Contact</a>
        </nav>

        <div class="flex gap-6 items-center">
            <div class="relative bg-gray-100 px-4 py-2 rounded-full flex items-center">
                <i class="fas fa-search text-gray-400 mr-2 text-sm"></i>
                <input type="text" placeholder="Search..." class="bg-transparent outline-none text-xs w-24">
            </div>
            <div class="relative cursor-pointer">
                <i class="fa-solid fa-cart-shopping text-gray-700 text-lg"></i>
                <span class="absolute -top-2 -right-2 bg-orange-500 text-white text-[10px] w-4 h-4 flex items-center justify-center rounded-full">0</span>
            </div>
            <a href="{{ route('auth.register') }}" class="bg-[#0f172a] text-white px-6 py-2 rounded-full font-bold hover:bg-orange-600 transition">Join Club</a>
        </div>
    </header>

    <section class="py-16 px-12 text-center">
        <span class="text-orange-main font-bold uppercase tracking-[0.3em] text-xs">The Pet Journal</span>
        <h1 class="text-4xl md:text-6xl font-extrabold text-[#0f172a] mt-4 mb-6">Tips, Stories & <span class="italic text-orange-main">Advice</span></h1>
        <p class="text-gray-500 max-w-2xl mx-auto font-medium">Discover an interesting collection of articles on pet care, lifestyle, and inspirational stories from the PetHub community.</p>
    </section>

    <section class="max-w-7xl mx-auto px-12 pb-24">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <article class="group cursor-pointer">
                <div class="relative overflow-hidden rounded-[30px] mb-6 shadow-lg">
                    <img src="https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?q=80&w=800" alt="Blog" class="w-full h-72 object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute top-4 left-4 bg-white px-4 py-1 rounded-full text-xs font-bold text-orange-main">Health</div>
                </div>
                <h3 class="text-2xl font-bold text-[#0f172a] group-hover:text-orange-main transition mb-3">5 Signs Your Pet Needs a Vet Checkup</h3>
                <p class="text-gray-500 text-sm line-clamp-2 mb-4 font-medium">Sometimes small changes in your pet's behavior can be a sign of serious health issues...</p>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-gray-200"></div>
                    <div>
                        <p class="text-xs font-bold text-gray-800">Dr. Sarah Loo</p>
                        <p class="text-[10px] text-gray-400">Oct 24, 2026 • 5 min read</p>
                    </div>
                </div>
            </article>

            <article class="group cursor-pointer">
                <div class="relative overflow-hidden rounded-[30px] mb-6 shadow-lg">
                    <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?q=80&w=800" alt="Blog" class="w-full h-72 object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute top-4 left-4 bg-white px-4 py-1 rounded-full text-xs font-bold text-orange-main">Lifestyle</div>
                </div>
                <h3 class="text-2xl font-bold text-[#0f172a] group-hover:text-orange-main transition mb-3">How to Socialize Your New Puppy</h3>
                <p class="text-gray-500 text-sm line-clamp-2 mb-4 font-medium">Socialization is key to ensuring your pet grows up to be calm, happy, and confident...</p>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-gray-200"></div>
                    <div>
                        <p class="text-xs font-bold text-gray-800">Aiman Hakim</p>
                        <p class="text-[10px] text-gray-400">Oct 20, 2026 • 8 min read</p>
                    </div>
                </div>
            </article>

            <article class="group cursor-pointer">
                <div class="relative overflow-hidden rounded-[30px] mb-6 shadow-lg">
                    <img src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?q=80&w=800" alt="Blog" class="w-full h-72 object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute top-4 left-4 bg-white px-4 py-1 rounded-full text-xs font-bold text-orange-main">Nutrition</div>
                </div>
                <h3 class="text-2xl font-bold text-[#0f172a] group-hover:text-orange-main transition mb-3">Best Diet for Your Senior Cat</h3>
                <p class="text-gray-500 text-sm line-clamp-2 mb-4 font-medium">Older cats require different nutrition to maintain a healthy weight and joint health...</p>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-gray-200"></div>
                    <div>