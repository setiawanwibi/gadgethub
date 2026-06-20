<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'GadgetHub')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
      html { scroll-behavior: smooth; }
      .active-link { border-bottom: 2px solid #EF4444; }
    </style>
</head>
<body class="bg-white text-gray-800 font-sans">

<!-- Navbar -->
<nav class="flex justify-between items-center py-4 px-8 shadow bg-white sticky top-0 z-50">
  <div class="flex items-center">
    <img src="{{ asset('images/logo gadgethub.png') }}" alt="Logo" class="h-10 mr-2" />
    <span class="text-xl font-bold text-black-500">Gadget</span><span class="text-xl font-bold text-red-500">Hub</span>
  </div>

  <ul class="flex space-x-6 justify-center">
    <li><a href="{{ url('/dashboard') }}" class="hover:text-red-500 transition duration-300">Home</a></li>
    <li><a href="#about" class="hover:text-red-500 transition duration-300">About</a></li>
    <li><a href="#contact" class="hover:text-red-500 transition duration-300">Contact</a></li>
    <li><a href="{{ url('/product') }}" class="hover:text-red-500 transition duration-300">Product</a></li>
  </ul>

  <ul class="flex items-center space-x-4">
    @auth
      <li>
          <a href="{{ url('/keranjang') }}" class="relative inline-block text-xl text-gray-700 hover:text-red-500">
            🛒
            @if($cartItemCount > 0)
                <span class="absolute -top-2 -right-2 bg-black text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">
                    {{ $cartItemCount }}
                </span>
            @endif
        </a>
      </li>

      <!-- Dropdown -->
      <li x-data="{ open: false }" class="relative">
        <button @click="open = !open" class="flex items-center space-x-2 font-semibold text-gray-700 focus:outline-none">
          <span>👤 {{ auth()->user()->name }}</span>
          <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2"
               viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
        <ul x-show="open" @click.outside="open = false"
            x-transition
            class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded shadow-lg z-50"
            style="display: none;">
          <li><a href="{{ url('/order') }}" class="block px-4 py-2 hover:bg-gray-100">📦 Order</a></li>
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

<!-- Main Content -->
<main class="min-h-screen bg-gray-100 py-8">
  @yield('content')
</main>

</body>
</html>
