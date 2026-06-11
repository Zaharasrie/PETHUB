<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Paws & Love</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}

body{background:#f5f5f5;}

/* NAVBAR */
.navbar{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 50px;
background:white;
box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

.logo{color:#ff7a00;font-weight:600;}

.navbar nav a{
margin:0 15px;
text-decoration:none;
color:#333;
}

.navbar nav a:hover{
color:#ff7a00;
}

/* HERO */
.hero{
display:flex;
justify-content:space-between;
align-items:center;
padding:50px;
background:#fff2e6;
}

.hero-text h1{
font-size:40px;
}

.hero-text span{
color:#ff7a00;
}

.hero-text p{
margin:15px 0;
}

.hero-text button{
background:#ff7a00;
color:white;
padding:12px 25px;
border:none;
border-radius:25px;
cursor:pointer;
}

.hero-text button:hover{
background:#e56700;
}

.hero img{
width:450px;
border-radius:20px;
}

/* CATEGORY */
.categories{
display:flex;
justify-content:space-between;
padding:30px;
}

.card{
width:23%;
padding:20px;
border-radius:15px;
display:flex;
justify-content:space-between;
align-items:center;
}

.card img{
width:70px;
}

.food{background:#fde8c8;}
.toys{background:#dff3e2;}
.acc{background:#dcecff;}
.groom{background:#ffe1e6;}

/* SERVICES */
.services{
display:flex;
justify-content:space-around;
padding:30px;
background:white;
}

.service{
display:flex;
align-items:center;
gap:15px;
}

.circle{
width:60px;
height:60px;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
color:white;
font-size:20px;
}

.orange{background:#ff7a00;}
.green{background:#7bb661;}
.blue{background:#6aaed6;}

/* FOOTER */
footer{
background:#f3e2d1;
padding:30px;
}

.footer{
display:flex;
justify-content:space-between;
}

.bottom{
text-align:center;
background:#ff7a00;
color:white;
padding:10px;
margin-top:20px;
}
</style>

</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
<div class="logo">🐾 Paws & Love</div>

<nav>
<a>Home</a>
<a>About Us</a>
<a>Products</a>
<a>Services</a>
<a>Blog</a>
<a>Contact Us</a>
</nav>

<div>🔍 👤 🛒</div>
</header>

<!-- HERO -->
<section class="hero">
<div class="hero-text">
<h1>Everything Your Pet Needs,<br><span>All in One Place</span></h1>
<p>Find the best food, toys, and accessories for your furry friends.</p>
<button onclick="alert('Go to shop!')">Shop Now 🐾</button>
</div>

<img src="https://images.unsplash.com/photo-1601758123927-196e4b3bcb7b">
</section>

<!-- CATEGORY -->
<section class="categories">

<div class="card food">
<div>
<h3>Pet Food</h3>
<p>High quality food</p>
</div>
<img src="https://cdn-icons-png.flaticon.com/512/1046/1046784.png">
</div>

<div class="card toys">
<div>
<h3>Toys</h3>
<p>Fun and safe toys</p>
</div>
<img src="https://cdn-icons-png.flaticon.com/512/616/616430.png">
</div>

<div class="card acc">
<div>
<h3>Accessories</h3>
<p>Collars & more</p>
</div>
<img src="https://cdn-icons-png.flaticon.com/512/616/616408.png">
</div>

<div class="card groom">
<div>
<h3>Grooming</h3>
<p>Keep pets clean</p>
</div>
<img src="https://cdn-icons-png.flaticon.com/512/1946/1946429.png">
</div>

</section>

<!-- SERVICES -->
<section class="services">

<div class="service">
<div class="circle orange">🐶</div>
<div>
<h4>Pet Grooming</h4>
<p>Professional grooming</p>
</div>
</div>

<div class="service">
<div class="circle green">🏠</div>
<div>
<h4>Pet Boarding</h4>
<p>Comfortable stay</p>
</div>
</div>

<div class="service">
<div class="circle blue">➕</div>
<div>
<h4>Veterinary Care</h4>
<p>Health checkups</p>
</div>
</div>

</section>

<!-- FOOTER -->
<footer>

<div class="footer">

<div>
<h2>🐾 Paws & Love</h2>
<p>We provide the best care for your pets.</p>
</div>

<div>
<h4>Quick Links</h4>
<p>Home<br>About<br>Products</p>
</div>

<div>
<h4>Contact</h4>
<p>012-5246152<br>Terengganu</p>
</div>

</div>

<div class="bottom">
© 2026 Paws & Love
</div>

</footer>

</body>
</html>