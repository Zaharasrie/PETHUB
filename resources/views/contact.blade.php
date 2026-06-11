<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Us | PetHub</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>

body{
    font-family:'Poppins',sans-serif;
    background:#f8f8f8;
}

.orange{
    color:#ff7a00;
}

.bg-orange{
    background:#ff7a00;
}

.hero-bg{
    background:#f8efe7;
}

.footer-bg{
    background:
    radial-gradient(circle at left,
    #0b1736,
    #081020);
}

.card{
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.social-btn:hover{
    background:#ff7a00;
    color:white;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<header class="bg-white shadow-sm sticky top-0 z-50">

<div class="max-w-7xl mx-auto px-6">

<div class="flex justify-between items-center h-20">

<div class="flex items-center gap-2">
<i class="fa-solid fa-paw text-[#ff7a00] text-3xl"></i>
<h1 class="text-3xl font-extrabold">
<span class="text-[#0f172a]">Pet</span><span class="text-[#ff7a00]">Hub</span>
</h1>
</div>

<nav class="hidden md:flex gap-8 font-medium">

<a href="{{ route('home') }}">Home</a>
<a href="{{ route('about') }}">About</a>
<a href="{{ route('pets') }}">Pets</a>
<a href="{{ route('shop') }}">Shop</a>
<a href="{{ route('services') }}">Services</a>
<a href="{{ route('blog') }}">Blog</a>

<a href="{{ route('contact') }}"
class="text-[#ff7a00] border-b-2 border-[#ff7a00] pb-1">
Contact
</a>

</nav>

<div class="flex items-center gap-4">

<div class="hidden md:flex bg-gray-100 rounded-full px-4 py-2">
<input
type="text"
placeholder="Search..."
class="bg-transparent outline-none text-sm">
</div>

<div class="relative">
<i class="fas fa-cart-shopping text-xl"></i>
<span
class="absolute -top-2 -right-2 bg-orange-500 text-white text-[10px] rounded-full h-4 w-4 flex items-center justify-center">
2
</span>
</div>

<a href="{{ route('auth.register') }}"
class="bg-[#081020] text-white px-6 py-2 rounded-full font-semibold">
Join Club
</a>

</div>

</div>

</div>

</header>

<!-- HERO -->

<section class="hero-bg">

<div class="max-w-7xl mx-auto px-6 py-14">

<div class="grid md:grid-cols-2 items-center gap-10">

<div>

<p class="uppercase tracking-widest font-semibold text-[#ff7a00] text-sm mb-4">
Contact Us
</p>

<h1 class="text-5xl font-extrabold text-[#081020] leading-tight">

We'd Love to Hear

<span class="text-[#ff7a00] block">
From You
</span>

</h1>

<p class="text-gray-600 mt-6 text-lg">

Have a question, feedback, or need help?
Our team is here for you and your pets.

</p>

</div>

<div class="flex justify-center">

<img
src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?w=1200"
class="rounded-full w-[500px] h-[250px] object-cover">

</div>

</div>

</div>

</section>

<!-- MAIN -->

<section class="max-w-7xl mx-auto px-6 py-10">

<div class="grid lg:grid-cols-2 gap-10">

<!-- FORM -->

<div class="bg-white rounded-3xl p-8 shadow-sm">

<h2 class="text-3xl font-bold mb-2">
Get In Touch
</h2>

<p class="text-gray-500 mb-8">
Fill out the form and we'll get back to you.
</p>

@if(session('success'))
<div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
{{ session('success') }}
</div>
@endif

<form method="POST"
action="{{ route('contact.submit') }}">

@csrf

<div class="grid md:grid-cols-2 gap-4 mb-4">

<input
name="name"
type="text"
placeholder="Your Name"
class="border rounded-xl px-4 py-3 w-full">

<input
name="email"
type="email"
placeholder="Your Email"
class="border rounded-xl px-4 py-3 w-full">

</div>

<input
name="subject"
type="text"
placeholder="Subject"
class="border rounded-xl px-4 py-3 w-full mb-4">

<textarea
name="message"
rows="6"
placeholder="Your Message"
class="border rounded-xl px-4 py-3 w-full mb-6"></textarea>

<button
class="w-full bg-[#ff7a00] hover:bg-orange-600 text-white py-4 rounded-xl font-semibold">

<i class="fa-solid fa-paper-plane mr-2"></i>
Send Message

</button>

</form>

</div>

<!-- CONTACT INFO -->

<div>

<h2 class="text-3xl font-bold mb-8">
Other Ways to Reach Us
</h2>

<div class="space-y-5">

<div class="bg-white p-6 rounded-3xl shadow-sm card flex items-center justify-between">

<div class="flex items-center gap-4">

<div class="w-14 h-14 bg-orange-100 rounded-full flex items-center justify-center">
<i class="fa-solid fa-phone text-[#ff7a00]"></i>
</div>

<div>
<h4 class="font-bold">Call Us</h4>
<p class="text-gray-500 text-sm">
Our team is just a phone call away.
</p>
</div>

</div>

<p class="font-bold text-[#ff7a00]">
+60 12-345 6789
</p>

</div>

<div class="bg-white p-6 rounded-3xl shadow-sm card flex items-center justify-between">

<div class="flex items-center gap-4">

<div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
<i class="fa-solid fa-envelope text-blue-600"></i>
</div>

<div>
<h4 class="font-bold">Email Us</h4>
<p class="text-gray-500 text-sm">
Drop us an email anytime.
</p>
</div>

</div>

<p class="font-bold text-[#ff7a00]">
hello@pethub.com
</p>

</div>

<div class="bg-white p-6 rounded-3xl shadow-sm card flex items-center justify-between">

<div class="flex items-center gap-4">

<div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
<i class="fa-solid fa-location-dot text-green-600"></i>
</div>

<div>
<h4 class="font-bold">Visit Us</h4>
<p class="text-gray-500 text-sm">
Come say hi to our team.
</p>
</div>

</div>

<p class="font-bold text-right">
123 Pet Street<br>
Kuala Lumpur
</p>

</div>

</div>

</div>

</div>

<!-- BANNER -->

<div class="mt-10 bg-[#f8efe7] rounded-3xl p-8 flex justify-between items-center">

<div class="flex items-center gap-5">

<div class="w-16 h-16 rounded-full bg-orange-100 flex items-center justify-center">
<i class="fa-solid fa-paw text-[#ff7a00] text-2xl"></i>
</div>

<div>
<h3 class="font-bold text-xl">
We're Here 24/7
</h3>

<p class="text-gray-600">
Your pets' happiness is our priority.
</p>
</div>

</div>

<i class="fa-regular fa-heart text-[#ff7a00] text-6xl opacity-40"></i>

</div>

<!-- SOCIAL -->

<div class="text-center mt-16">

<p class="uppercase text-[#ff7a00] font-semibold tracking-widest text-sm">
Stay Connected
</p>

<h2 class="text-4xl font-bold mt-2 mb-8">
Follow The Pack
</h2>

<div class="flex justify-center gap-4">

<a class="social-btn w-12 h-12 bg-white rounded-full shadow flex items-center justify-center">
<i class="fab fa-facebook-f"></i>
</a>

<a class="social-btn w-12 h-12 bg-white rounded-full shadow flex items-center justify-center">
<i class="fab fa-instagram"></i>
</a>

<a class="social-btn w-12 h-12 bg-white rounded-full shadow flex items-center justify-center">
<i class="fab fa-tiktok"></i>
</a>

<a class="social-btn w-12 h-12 bg-white rounded-full shadow flex items-center justify-center">
<i class="fab fa-twitter"></i>
</a>

<a class="social-btn w-12 h-12 bg-white rounded-full shadow flex items-center justify-center">
<i class="fab fa-youtube"></i>
</a>

</div>

</div>

</section>

<!-- FOOTER -->

<footer class="footer-bg text-white mt-16">

<div class="max-w-7xl mx-auto px-6 py-16">

<div class="grid md:grid-cols-5 gap-10">

<div>

<div class="flex items-center gap-2 mb-4">
<i class="fa-solid fa-paw text-[#ff7a00] text-2xl"></i>
<h2 class="text-3xl font-bold">PetHub</h2>
</div>

<p class="text-gray-400 text-sm">
Pioneering the future of pet lifestyle since 2026.
</p>

</div>

<div>
<h4 class="font-bold mb-4">Quick Links</h4>
<ul class="space-y-2 text-gray-400">
<li>Home</li>
<li>About</li>
<li>Pets</li>
<li>Shop</li>
</ul>
</div>

<div>
<h4 class="font-bold mb-4">Support</h4>
<ul class="space-y-2 text-gray-400">
<li>Help Center</li>
<li>Shipping Policy</li>
<li>Refund Policy</li>
</ul>
</div>

<div>
<h4 class="font-bold mb-4">Contact</h4>
<p class="text-gray-400">hello@pethub.com</p>
<p class="text-gray-400">+60 12-345 6789</p>
</div>

<div>

<h4 class="font-bold mb-4">
Newsletter
</h4>

<div class="flex">

<input
type="email"
placeholder="Your email"
class="flex-1 bg-[#17223b] px-4 py-3 rounded-l-xl outline-none">

<button
class="bg-[#ff7a00] px-5 rounded-r-xl">
<i class="fa-solid fa-paper-plane"></i>
</button>

</div>

</div>

</div>

<div class="border-t border-white/10 mt-12 pt-8 text-center text-gray-400 text-sm">
© 2026 PetHub Global. All Rights Reserved.
</div>

</div>

</footer>

</body>
</html>