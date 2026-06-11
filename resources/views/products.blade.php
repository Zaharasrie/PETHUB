<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetHub Shop - Premium Products</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; background-color: #fcfcfc; }
        .text-orange-main { color: #E67E22; }
        .bg-orange-main { background-color: #E67E22; }
        .product-card:hover .cart-btn { bottom: 20px; opacity: 1; }
    </style>
</head>
<body>

    <nav class="flex items-center justify-between px-10 py-4 bg-white sticky top-0 z-50 shadow-md">
        <div class="flex items-center gap-2">
            <div class="text-orange-main text-3xl"><i class="fas fa-paw"></i></div>
            <h1 class="font-bold text-xl uppercase tracking-tighter">PetHub <span class="text-orange-main text-xs italic">Shop</span></h1>
        </div>
        <ul class="hidden md:flex space-x-8 font-medium text-gray-700">
            <li><a href="index.html" class="hover:text-orange-main transition">Home</a></li>
            <li><a href="about.html" class="hover:text-orange-main transition">About Us</a></li>
            <li><a href="services.html" class="hover:text-orange-main transition">Services</a></li>
            <li><a href="products.html" class="text-orange-main border-b-2 border-orange-main">Products</a></li>
            <li><a href="blog.html" class="hover:text-orange-main transition">Blog</a></li>
        </ul>
        <div class="flex items-center gap-5 text-gray-600">
            <div class="relative cursor-pointer">
                <i class="fas fa-shopping-cart text-xl"></i>
                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] rounded-full px-1.5 py-0.5">3</span>
            </div>
            <i class="far fa-user text-xl cursor-pointer"></i>
        </div>
    </nav>

    <header class="py-12 px-10 text-center bg-[#FFF9F3]">
        <h1 class="text-4xl font-extrabold text-gray-900 mb-2">Pet Essentials Shop</h1>
        <p class="text-gray-500">Only the highest quality products for your best friends.</p>
    </header>

    <div class="max-w-7xl mx-auto px-10 py-12 flex flex-col md:flex-row gap-10">
        
        <aside class="w-full md:w-64 space-y-8">
            <div>
                <h3 class="font-bold text-lg mb-4 border-b pb-2">Categories</h3>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex justify-between hover:text-orange-main cursor-pointer transition font-semibold">
                        <span><i class="fas fa-cat mr-2"></i> Cats</span> <span>(12)</span>
                    </li>
                    <li class="flex justify-between hover:text-orange-main cursor-pointer transition">
                        <span><i class="fas fa-dog mr-2"></i> Dogs</span> <span>(18)</span>
                    </li>
                    <li class="flex justify-between hover:text-orange-main cursor-pointer transition">
                        <span><i class="fas fa-dove mr-2"></i> Birds</span> <span>(5)</span>
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="font-bold text-lg mb-4 border-b pb-2">Price Range</h3>
                <input type="range" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-orange-500">
                <div class="flex justify-between text-sm mt-2 text-gray-500">
                    <span>$0</span><span>$500</span>
                </div>
            </div>
        </aside>

        <main class="flex-1 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <div class="product-card group relative bg-white rounded-3xl p-4 shadow-sm border border-gray-100 transition-all hover:shadow-2xl">
                <div class="relative over flow-hidden rounded-2xl bg-gray-50">
                    <span class="absolute top-3 left-3 z-10 bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded-full uppercase">Hot Sale</span>
                    <img src="https://images.unsplash.com/photo-1589924691995-400dc9ecc119?q=80&w=600" class="w-full h-56 object-cover group-hover:scale-110 transition duration-500">
                    <button class="cart-btn absolute -bottom-10 left-1/2 -translate-x-1/2 w-4/5 bg-gray-900 text-white py-3 rounded-xl font-bold opacity-0 transition-all duration-300 hover:bg-orange-main">
                        Add to Cart
                    </button>
                </div>
                <div class="mt-4 px-2">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-xs text-orange-main font-bold uppercase tracking-widest">Food</span>
                        <div class="text-yellow-400 text-xs"><i class="fas fa-star"></i> 4.8</div>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg group-hover:text-orange-main transition">Premium Salmon Feast</h3>
                    <p class="text-orange-main font-bold text-xl mt-2">$25.00 <span class="text-gray-300 text-sm line-through ml-2 font-normal">$35.00</span></p>
                </div>
            </div>

            <div class="product-card group relative bg-white rounded-3xl p-4 shadow-sm border border-gray-100 transition-all hover:shadow-2xl">
                <div class="relative overflow-hidden rounded-2xl bg-gray-50">
                    <span class="absolute top-3 left-3 z-10 bg-orange-main text-white text-[10px] font-bold px-2 py-1 rounded-full uppercase">New</span>
                    <img src="https://images.unsplash.com/photo-1541599540903-21b37342e756?q=80&w=600" class="w-full h-56 object-cover group-hover:scale-110 transition duration-500">
                    <button class="cart-btn absolute -bottom-10 left-1/2 -translate-x-1/2 w-4/5 bg-gray-900 text-white py-3 rounded-xl font-bold opacity-0 transition-all duration-300 hover:bg-orange-main">
                        Add to Cart
                    </button>
                </div>
                <div class="mt-4 px-2">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-xs text-blue-500 font-bold uppercase tracking-widest">Accessories</span>
                        <div class="text-yellow-400 text-xs"><i class="fas fa-star"></i> 4.5</div>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg group-hover:text-orange-main transition">Cozy Velvet Bed</h3>
                    <p class="text-orange-main font-bold text-xl mt-2">$45.00</p>
                </div>
            </div>

            <div class="product-card group relative bg-white rounded-3xl p-4 shadow-sm border border-gray-100 transition-all hover:shadow-2xl">
                <div class="relative overflow-hidden rounded-2xl bg-gray-50">
                    <img src="https://images.unsplash.com/photo-1591768793355-74d7c50604f7?q=80&w=600" class="w-full h-56 object-cover group-hover:scale-110 transition duration-500">
                    <button class="cart-btn absolute -bottom-10 left-1/2 -translate-x-1/2 w-4/5 bg-gray-900 text-white py-3 rounded-xl font-bold opacity-0 transition-all duration-300 hover:bg-orange-main">
                        Add to Cart
                    </button>
                </div>
                <div class="mt-4 px-2">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-xs text-green-500 font-bold uppercase tracking-widest">Health</span>
                        <div class="text-yellow-400 text-xs"><i class="fas fa-star"></i> 5.0</div>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg group-hover:text-orange-main transition">Organic Paw Balm</h3>
                    <p class="text-orange-main font-bold text-xl mt-2">$12.00</p>
                </div>
</div>

        </main>
    </div>

    <section class="mx-10 mb-20">
        <div class="max-w-7xl mx-auto bg-gray-900 rounded-[40px] p-12 flex flex-col md:flex-row items-center justify-between text-white relative overflow-hidden">
            <div class="relative z-10 md:w-1/2">
                <h2 class="text-4xl font-bold mb-4">First Order Discount!</h2>
                <p class="text-gray-400 text-lg mb-6">Use code <span class="text-orange-main font-bold border-2 border-dashed border-orange-main px-4 py-1">PETHUB20</span> at checkout for 20% OFF.</p>
                <button class="bg-orange-main text-white px-8 py-3 rounded-full font-bold hover:bg-orange-600 transition">Shop Now</button>
            </div>
            <div class="relative z-10 mt-10 md:mt-0">
                <img src="https://www.pngarts.com/files/4/Dog-PNG-High-Quality-Image.png" class="w-64 filter drop-shadow-2xl">
            </div>
            <div class="absolute -top-20 -right-20 w-80 h-80 bg-orange-main rounded-full opacity-10"></div>
        </div>
    </section>

</body>
</html>