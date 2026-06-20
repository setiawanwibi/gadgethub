@extends('layouts.admin')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Daftar Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

<div class="px-8 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold">Daftar Produk</h1>
        <div class="flex gap-4">
            <a href="{{ route('products.create') }}" class="bg-black text-white px-5 py-2 rounded-full shadow hover:bg-gray-800 transition">
                Tambah Produk
            </a>
        </div>
    </div>

    <!-- Filter Kategori -->
    <div class="flex gap-6 mb-8">
        @php
            $categories = ['Smartphone', 'Computers', 'Monitor', 'Television'];
            $icons = [
                'Smartphone' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M7 2h10a1 1 0 011 1v18a1 1 0 01-1 1H7a1 1 0 01-1-1V3a1 1 0 011-1z"/></svg>',
                'Computers' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M4 4h16v12H4z"/><path d="M12 16v4m-4 0h8"/></svg>',
                'Monitor' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M4 5h16v10H4z"/><path d="M12 15v4m-4 0h8"/></svg>',
                'Television' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M2 7h20v10H2z"/><path d="M8 21h8"/></svg>',
            ];
            $currentCategory = request('category');
        @endphp

        <a href="{{ route('products.index') }}"
        class="bg-white border rounded-xl px-6 py-3 w-36 text-center shadow-sm hover:shadow-md transition cursor-pointer flex items-center justify-center gap-2 {{ !$currentCategory ? 'ring-2 ring-black' : '' }}">

        <!-- Heroicons: Squares2x2 (grid style) -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
        <path stroke-linecap="round" stroke-linejoin="round"
                d="M3.75 4.5h3a.75.75 0 01.75.75v3a.75.75 0 01-.75.75h-3a.75.75 0 01-.75-.75v-3a.75.75 0 01.75-.75zM13.5 4.5h3a.75.75 0 01.75.75v3a.75.75 0 01-.75.75h-3a.75.75 0 01-.75-.75v-3a.75.75 0 01.75-.75zM3.75 13.5h3a.75.75 0 01.75.75v3a.75.75 0 01-.75.75h-3a.75.75 0 01-.75-.75v-3a.75.75 0 01.75-.75zM13.5 13.5h3a.75.75 0 01.75.75v3a.75.75 0 01-.75.75h-3a.75.75 0 01-.75-.75v-3a.75.75 0 01.75-.75z" />
        </svg>
        Products
        </a>

        @foreach ($categories as $category)
            <a href="{{ route('products.index', ['category' => $category]) }}"
               class="bg-white border rounded-xl px-6 py-3 w-36 text-center shadow-sm hover:shadow-md transition cursor-pointer {{ $currentCategory === $category ? 'ring-2 ring-black' : '' }}">
                {!! $icons[$category] !!}
                <p class="text-sm mt-2">{{ $category }}</p>
            </a>
        @endforeach
    </div>

    <!-- Grid Produk -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse ($products as $product)
            @if (!$currentCategory || $product->category === $currentCategory)
            <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition relative">
                <div class="h-48 bg-gray-50 flex items-center justify-center overflow-hidden rounded-t-xl">
                    @if ($product->image && file_exists(public_path('storage/' . $product->image)))
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="object-contain h-full w-full" />
                    @else
                        <div class="text-gray-400 text-sm">No Image</div>
                    @endif
                </div>
                <div class="p-4 space-y-1">
                    <h3 class="text-sm font-semibold text-gray-800 truncate">{{ $product->name }}</h3>
                    <p class="text-xs text-gray-500">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-600 line-clamp-2">{{ $product->description }}</p>
                    <p class="text-xs text-green-600 font-medium">Stok: {{ $product->stock }}</p>
                </div>
                <div class="absolute bottom-4 right-4 flex gap-2">
                    <!-- Edit Button -->
                    <a href="{{ route('products.edit', $product->id) }}" class="bg-yellow-500 text-white p-2 rounded-full hover:bg-yellow-600 transition" title="Edit Produk">
                        <!-- Ganti dengan ikon pensil -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M16.5 3.5a2.121 2.121 0 113 3L7 19.5H3.5V16L16.5 3.5z" />
                        </svg>
                    </a>

                    <!-- Delete Button -->
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white p-2 rounded-full hover:bg-red-600 transition" title="Hapus Produk">
                            <!-- Ganti dengan ikon tempat sampah -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0a1 1 0 011 1v0a1 1 0 01-1 1H7a1 1 0 01-1-1v0a1 1 0 011-1h10z" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            @endif
        @empty
            <p class="text-center col-span-full text-gray-500">Belum ada produk</p>
        @endforelse
    </div>
</div>

</body>
</html>
@endsection
