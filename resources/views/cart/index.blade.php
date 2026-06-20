@extends('layouts.app')

@section('title', 'Keranjang Belanja | GadgetHub')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-8">
    <h1 class="text-3xl font-extrabold text-gray-800 mb-8">🛒 Keranjang Belanja</h1>

    @if(session('success'))
        <div id="success-message" class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
        <script>
            setTimeout(() => {
                document.getElementById('success-message')?.remove();
            }, 2000);
        </script>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
    @endif

    @if(count($cart) > 0)
        <div class="bg-white shadow rounded p-6 space-y-4">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left font-bold text-gray-700 border-b border-gray-300 text-lg">
                        <th class="pb-3">Pesanan</th>
                        <th class="pb-3">Harga</th>
                        <th class="pb-3 text-center">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($products as $product)
                        @php
                            $qty = $cart[$product->id] ?? 0;
                            $subtotal = $product->price * $qty;
                            $total += $subtotal;
                        @endphp
                        <tr class="border-b border-gray-100 py-3">
                            <td class="py-4">
                                <div class="flex items-center space-x-4 shadow-sm rounded border border-gray-200 p-4">
                                    <div class="w-12 h-18 bg-gray-100 flex items-center justify-center rounded overflow-hidden">
                                        @if ($product->image && file_exists(public_path('storage/' . $product->image)))
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="object-contain w-full h-full">
                                        @else
                                            <span class="text-gray-400 text-sm">Tidak ada gambar</span>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="font-medium text-base text-gray-800">{{ $product->name }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="text-gray-700 py-4">Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <form action="{{ route('cart.decrease', $product->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="w-8 h-8 bg-gray-200 rounded-full text-lg font-bold hover:bg-gray-300">−</button>
                                    </form>
                                    <span class="font-semibold">{{ $qty }}</span>
                                    <form action="{{ route('cart.increase', $product->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="w-8 h-8 bg-gray-200 rounded-full text-lg font-bold hover:bg-gray-300">+</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-right mt-6 space-y-1">
                <p class="text-sm">Subtotal untuk pesanan: <span class="font-semibold">Rp{{ number_format($total, 0, ',', '.') }}</span></p>
                <div class="bg-gray-100 p-4 rounded-md text-lg font-bold">
                    Total Pembayaran: <span class="text-red-600">Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="text-right mt-6">
                <form action="{{ route('checkout.show') }}" method="GET">
                    <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700 transition">Checkout</button>
                </form>
            </div>
        </div>
    @else
        <p>Keranjang belanja kosong.</p>
    @endif
</div>
@endsection
