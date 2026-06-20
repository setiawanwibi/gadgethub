@extends('layouts.app')

@section('title', 'Daftar Produk | GadgetHub')

@section('content')

@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded shadow" id="success-alert">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded shadow" id="error-alert">
        {{ session('error') }}
    </div>
@endif

@if(session('checkout_success'))
    <div class="mb-4 p-4 bg-blue-100 text-blue-700 rounded shadow" id="checkout-alert">
        {{ session('checkout_success') }}
    </div>
@endif

<div class="max-w-7xl mx-auto px-6 py-8">
    <!-- Judul -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Daftar Produk</h1>
    </div>

    <!-- Filter Kategori -->
    <div class="flex flex-wrap gap-3 mb-6">
        @php
            $categories = [
                ['name' => 'All', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>'],
                ['name' => 'Smartphone', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 4h10a1 1 0 011 1v14a1 1 0 01-1 1H7a1 1 0 01-1-1V5a1 1 0 011-1zm5 14h.01"/></svg>'],
                ['name' => 'Computers', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v1a3 3 0 006 0v-1m-6 0h6M4 6h16v10H4z"/></svg>'],
                ['name' => 'Monitor', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h16v12H4zM8 20h8"/></svg>'],
                ['name' => 'Television', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2 7h20v12H2zM8 21h8"/></svg>'],
            ];
        @endphp

        @foreach ($categories as $cat)
            <button onclick="filterByCategory('{{ strtolower($cat['name']) }}')"
                class="flex items-center gap-2 border px-4 py-2 rounded-xl bg-white shadow-sm hover:bg-gray-200 transition text-sm font-medium"
                id="tab-{{ strtolower($cat['name']) }}">
                {!! $cat['icon'] !!}
                {{ $cat['name'] }}
            </button>
        @endforeach
    </div>

    <!-- Pencarian -->
    <div class="mb-6">
        <input type="text" id="searchInput" onkeyup="filterProducts()" placeholder="Cari produk..." class="w-full px-4 py-3 border rounded-xl shadow-sm focus:outline-none focus:ring focus:border-blue-300">
    </div>

<!-- Daftar Produk -->
<div id="productList" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach($products as $product)
        <div class="bg-white rounded-2xl shadow-md hover:shadow-lg transition overflow-hidden relative product-card flex flex-col" data-category="{{ strtolower($product->category) }}">
            
            <!-- Gambar Produk -->
            <div class="bg-white flex items-center justify-center h-48 p-3 overflow-hidden">
                @if ($product->image && file_exists(public_path('storage/' . $product->image)))
                    <img src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        class="max-h-full max-w-full object-contain" />
                @else
                    <span class="text-gray-400 text-sm">Tidak ada gambar</span>
                @endif
            </div>

            <!-- Info Produk -->
            <div class="p-4 flex-grow">
                <h3 class="text-base font-semibold mb-1">{{ $product->name }}</h3>
                <p class="text-sm text-gray-700 mb-1">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                <p class="text-sm text-gray-500 truncate mb-1">{{ $product->description }}</p>
                <p class="text-sm font-semibold text-green-600">Stok: {{ $product->stock }}</p>
            </div>

            <!-- Tombol Tambah ke Keranjang -->
            <form method="POST" action="{{ route('cart.add', $product->id) }}" class="absolute bottom-4 right-4">
                @csrf
                <input type="hidden" name="quantity" value="1" />
                <button type="submit"
                    class="bg-black hover:bg-gray-800 text-white w-10 h-10 rounded-full flex items-center justify-center shadow-lg text-lg font-bold disabled:opacity-50 disabled:cursor-not-allowed"
                    @if($product->stock == 0) disabled @endif
                    title="{{ $product->stock == 0 ? 'Stok habis' : 'Tambah ke keranjang' }}">
                    +
                </button>
            </form>
        </div>
    @endforeach
</div>

<!-- Script Filter -->
<script>
    function filterProducts() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const cards = document.querySelectorAll('.product-card');
        cards.forEach(card => {
            const name = card.querySelector('h3').innerText.toLowerCase();
            card.style.display = name.includes(input) ? '' : 'none';
        });
    }

    function filterByCategory(category) {
        const cards = document.querySelectorAll('.product-card');
        cards.forEach(card => {
            const cardCategory = card.dataset.category;
            card.style.display = category === 'all' || cardCategory === category ? '' : 'none';
        });
        // Reset search input saat filter kategori diubah
        document.getElementById('searchInput').value = '';
    }
</script>

<!-- Script Auto Hide Alert -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const successAlert = document.getElementById('success-alert');
        const errorAlert = document.getElementById('error-alert');
        const checkoutAlert = document.getElementById('checkout-alert');

        if (successAlert) {
            setTimeout(() => successAlert.style.display = 'none', 2500);
        }
        if (errorAlert) {
            setTimeout(() => errorAlert.style.display = 'none', 2500);
        }
        if (checkoutAlert) {
            setTimeout(() => checkoutAlert.style.display = 'none', 2500);
        }
    });
</script>

@endsection