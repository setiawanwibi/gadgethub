<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Welcome to GadgetHub</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <style>
    html {
      scroll-behavior: smooth;
    }
    .active-link {
      border-bottom: 2px solid #EF4444; /* red-500 */
    }
    nav .group:hover ul {
      display: block;
    }
  </style>
</head>
<body class="bg-white text-gray-800">

  <!-- Navbar -->
  <nav class="flex justify-between items-center py-4 px-8 shadow bg-white sticky top-0 z-50">
    <div class="flex items-center">
      <img src="{{ asset('images/logo gadgethub.png') }}" alt="Logo" class="h-10 mr-2" />
      <span class="text-xl font-bold text-black-500">Gadget</span><span class="text-xl font-bold text-red-500">Hub</span>
    </div>

    <ul class="flex space-x-6 justify-center">
      <li><a href="#home" class="hover:text-red-500 transition duration-300">Home</a></li>
      <li><a href="#about" class="hover:text-red-500 transition duration-300">About</a></li>
      <li><a href="#contact" class="hover:text-red-500 transition duration-300">Contact</a></li>
      <li><a href="{{ url('/product') }}" class="hover:text-red-500 transition duration-300">Product</a></li>
    </ul>

    <ul class="flex items-center space-x-4">
      @auth
        <li class="relative group">
          <button class="flex items-center space-x-2 font-semibold text-gray-700 focus:outline-none">
            <span>👤 {{ auth()->user()->name }}</span>
            <svg class="w-4 h-4 transform group-hover:rotate-180 transition duration-300" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>
          <ul class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded shadow-lg hidden group-hover:block z-50">
            <li>
              <a href="{{ url('/order') }}" class="block px-4 py-2 hover:bg-gray-100">📦 Order</a>
            </li>
            <li>
              <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-red-100 text-red-600">🚪 Logout</button>
              </form>
            </li>
          </ul>
        </li>
      @else
        <li><a href="{{ url('/register') }}" class="hover:text-red-500 transition duration-300">Sign Up</a></li>
        <li><a href="{{ url('/login') }}" class="bg-black text-white px-3 py-1 rounded hover:bg-gray-800 transition duration-300">Login</a></li>
      @endauth
    </ul>
  </nav>

<!-- Hero Section -->
<section id="home" class="flex flex-col md:flex-row items-center justify-between px-8 py-24 mt-16">
  <div class="md:w-1/2 bg-gray-50 p-6 rounded shadow">
    <h1 class="text-4xl font-bold mb-4">
      <span class="text-black">Gadget</span><span class="text-red-500">Hub</span>
    </h1>
    <p class="mb-4">
      GadgetHub adalah platform toko online berbasis web yang dirancang untuk menjual berbagai produk elektronik dan gadget secara digital.
    </p>
    <p>
      GadgetHub hadir untuk mendukung transformasi digital toko konvensional melalui sistem yang efisien, aman, dan mudah digunakan oleh pelanggan maupun pengelola.
    </p>
  </div>
  <div class="md:w-1/2 mt-8 md:mt-0 md:ml-8">
    <img src="{{ asset('images/gadgethub.jpg') }}" alt="GadgetHub" class="w-full rounded shadow object-cover">
  </div>
</section>

<!-- About Section -->
<section id="about" class="px-8 py-20 bg-white">
  <h2 class="text-4xl font-bold text-center mb-10">About <span class="text-red-500">Us</span></h2>

  <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-8 items-center">
    <div class="space-y-4 text-gray-700 text-lg">
      <p>
        <strong class="text-black">GadgetHub</strong> adalah platform toko online yang menyediakan berbagai produk elektronik dan gadget untuk mendukung transformasi digital toko konvensional.
      </p>
      <p>
        Kami hadir dengan layanan yang <span class="font-semibold text-red-500">cepat</span>, <span class="font-semibold text-red-500">aman</span>, dan <span class="font-semibold text-red-500">efisien</span> bagi pelanggan dari seluruh Indonesia.
      </p>
      <p class="text-sm mt-2 font-medium text-gray-600">📍 Lokasi: Jl. Elektronika No.123, Jakarta</p>
    </div>
    <div class="rounded-lg overflow-hidden shadow-lg">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.123456789012!2d106.8223456789012!3d-6.200123456789012!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f123456789ab%3A0x123456789abcdef0!2sJl.%20Elektronika%20No.123%2C%20Jakarta!5e0!3m2!1sen!2sid!4v1234567890123!5m2!1sen!2sid"
        width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>
</section>

<!-- Product Categories -->
<section id="categories" class="px-8 py-20 bg-gray-100">
  <h2 class="text-3xl font-bold text-center mb-8">Our <span class="text-red-500">Products</span></h2>

  <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-5xl mx-auto">
    <div class="bg-white p-6 rounded-lg shadow text-center hover:shadow-lg transition">
      <img src="https://img.icons8.com/ios-filled/50/000000/smartphone-tablet.png" class="mx-auto mb-4" alt="Smartphone">
      <p class="font-semibold text-gray-800">Smartphone</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow text-center hover:shadow-lg transition">
      <img src="https://img.icons8.com/ios-filled/50/000000/laptop.png" class="mx-auto mb-4" alt="Computers">
      <p class="font-semibold text-gray-800">Computers</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow text-center hover:shadow-lg transition">
      <img src="https://img.icons8.com/ios-filled/50/000000/monitor.png" class="mx-auto mb-4" alt="Monitor">
      <p class="font-semibold text-gray-800">Monitor</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow text-center hover:shadow-lg transition">
      <img src="https://img.icons8.com/ios-filled/50/000000/tv.png" class="mx-auto mb-4" alt="Television">
      <p class="font-semibold text-gray-800">Television</p>
    </div>
  </div>
</section>

<!-- Visi Misi -->
<section class="px-8 py-20 bg-white">
  <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-10">
    <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition">
      <h3 class="text-2xl font-bold text-red-500 mb-4">Visi</h3>
      <p class="text-gray-700 leading-relaxed">
        Menjadi toko online elektronik dan gadget terdepan yang menyediakan produk berkualitas dengan layanan terbaik untuk masyarakat Indonesia.
      </p>
    </div>
    <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition">
      <h3 class="text-2xl font-bold text-red-500 mb-4">Misi</h3>
      <ul class="list-disc list-inside space-y-2 text-gray-700">
        <li>Menyediakan produk elektronik terbaru dan terpercaya.</li>
        <li>Memberikan layanan pelanggan yang cepat dan responsif.</li>
        <li>Mendukung UMKM melalui transformasi digital.</li>
      </ul>
    </div>
  </div>
</section>

<!-- Keunggulan -->
<section class="bg-gray-100 px-8 py-20">
  <h3 class="text-3xl font-bold text-center mb-10">Why <span class="text-red-500">Choose Us?</span></h3>
  <div class="max-w-5xl mx-auto grid md:grid-cols-3 gap-6 text-center">
    <div class="p-6 bg-gradient-to-r from-red-500 to-red-400 text-white rounded-xl shadow-md hover:shadow-xl transition">
      <img src="https://www.svgrepo.com/show/387508/express-delivery.svg" class="mx-auto mb-3 h-12" alt="Fast Delivery">
      <h4 class="text-lg font-semibold">Pengiriman Cepat</h4>
      <p class="text-sm mt-2">Pesanan Anda dikirim dalam waktu singkat ke seluruh Indonesia.</p>
    </div>
    <div class="p-6 bg-gradient-to-r from-black to-gray-800 text-white rounded-xl shadow-md hover:shadow-xl transition">
      <img src="https://img.icons8.com/ios-filled/50/ffffff/verified-account.png" class="mx-auto mb-3 h-12" alt="Quality">
      <h4 class="text-lg font-semibold">Produk Berkualitas</h4>
      <p class="text-sm mt-2">Hanya menjual produk original & bergaransi resmi.</p>
    </div>
    <div class="p-6 bg-gradient-to-r from-gray-700 to-gray-900 text-white rounded-xl shadow-md hover:shadow-xl transition">
      <img src="https://img.icons8.com/ios-filled/50/ffffff/technical-support.png" class="mx-auto mb-3 h-12" alt="Support">
      <h4 class="text-lg font-semibold">Dukungan 24/7</h4>
      <p class="text-sm mt-2">Customer support siap membantu kapan pun dibutuhkan.</p>
    </div>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="x-8 py-20 bg-white">
  <h2 class="text-3xl font-bold text-center mb-10">Contact <span class="text-red-500">Us</span></h2>
  <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-6">
    <div class="bg-red-500 text-white p-8 rounded-xl flex flex-col items-center justify-center shadow-lg hover:shadow-2xl transition">
      <img src="https://img.icons8.com/ios-filled/50/ffffff/instagram-new.png" class="h-12 mb-3" alt="Instagram">
      <p class="text-lg font-semibold">@GadgetHub.Id</p>
    </div>
    <div class="bg-black text-white p-8 rounded-xl flex flex-col items-center justify-center shadow-lg hover:shadow-2xl transition">
      <img src="https://img.icons8.com/ios-filled/50/ffffff/whatsapp--v1.png" class="h-12 mb-3" alt="WhatsApp">
      <p class="text-lg font-semibold">+62 857-6368-0766</p>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-gray-200 text-center text-sm text-gray-600 py-6 mt-10 border-t border-gray-300">
  <p>&copy; {{ date('Y') }} GadgetHub. All rights reserved.</p>
</footer>

  <!-- Scroll Highlight Script -->
  <script>
    const sections = document.querySelectorAll("section");
    const navLinks = document.querySelectorAll("nav ul li a");

    window.addEventListener("scroll", () => {
      let current = "";
      sections.forEach((section) => {
        const sectionTop = section.offsetTop - 100;
        if (pageYOffset >= sectionTop) {
          current = section.getAttribute("id");
        }
      });

      navLinks.forEach((link) => {
        link.classList.remove("active-link");
        if (link.getAttribute("href").slice(1) === current) {
          link.classList.add("active-link");
        }
      });
    });
  </script>

</body>
</html>
