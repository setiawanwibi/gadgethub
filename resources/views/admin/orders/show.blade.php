@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6 text-gray-800">Detail Pesanan #{{ $order->id }}</h1>

<div class="bg-white shadow rounded-xl p-6 space-y-6">

    {{-- Informasi Pelanggan --}}
    <div>
        <h2 class="text-lg font-semibold mb-2">Informasi Pelanggan</h2>
        <p><strong>Nama:</strong> {{ $order->user->name ?? '-' }}</p>
        <p><strong>Email:</strong> {{ $order->email }}</p>
        <p><strong>Telepon:</strong> {{ $order->phone }}</p>
        <p><strong>Alamat:</strong> {{ $order->address }}</p>
    </div>

    {{-- Pembayaran --}}
    <div>
        <h2 class="text-lg font-semibold mb-2">Detail Pembayaran</h2>
        <p><strong>Metode Pembayaran:</strong> {{ $order->payment_type ? strtoupper($order->payment_type) : 'SNAP' }}</p>
        <p><strong>Total:</strong> Rp{{ number_format($order->total_price) }}</p>
        <p><strong>Tanggal Pesan:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
    </div>

    {{-- Daftar Produk --}}
    <div>
        <h2 class="text-lg font-semibold mb-2">Daftar Produk</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left text-gray-700">
                <thead class="bg-gray-200 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-2">Nama Produk</th>
                        <th class="px-4 py-2">Harga</th>
                        <th class="px-4 py-2">Jumlah</th>
                        <th class="px-4 py-2">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($order->items as $item)
                    <tr>
                        <td class="px-4 py-2">{{ $item->product->name ?? '-' }}</td>
                        <td class="px-4 py-2">Rp{{ number_format($item->price) }}</td>
                        <td class="px-4 py-2">{{ $item->quantity }}</td>
                        <td class="px-4 py-2">Rp{{ number_format($item->price * $item->quantity) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tombol Kembali --}}
    <div class="pt-4">
        <a href="{{ route('admin.orders.index') }}" class="inline-block bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
            ← Kembali ke Daftar Pesanan
        </a>
    </div>
</div>
@endsection
