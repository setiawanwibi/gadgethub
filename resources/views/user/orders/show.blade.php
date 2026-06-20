@extends('layouts.app')

@section('content')
<div class="container mx-auto max-w-4xl p-6">
    <h2 class="text-3xl font-bold mb-6 text-center text-gray-800">📦 Detail Pesanan</h2>

    <!-- Info Pesanan -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6 space-y-3 border border-gray-200">
        <div class="flex justify-between">
            <p><span class="font-semibold text-gray-700">ID Pesanan:</span> #{{ $order->id }}</p>
            <p><span class="font-semibold text-gray-700">Tanggal:</span> {{ $order->created_at->format('d M Y') }}</p>
        </div>

        <p>
            <span class="font-semibold text-gray-700">Status:</span>
            @if ($order->payment_status === 'paid')
                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-sm font-semibold">Sudah Dibayar</span>
            @elseif ($order->payment_status === 'shipped')
                <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-full text-sm font-semibold">Dikirim</span>
            @elseif ($order->payment_status === 'pending')
                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-sm font-semibold">Menunggu Pembayaran</span>
            @else
                <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded-full text-sm italic">Belum Dibayar</span>
            @endif
        </p>

        <p><span class="font-semibold text-gray-700">Metode Pembayaran:</span> {{ $order->payment_type ? strtoupper($order->payment_type) : 'SNAP' }}</p>
        <p><span class="font-semibold text-gray-700">Alamat Pengiriman:</span> {{ $order->address }}</p>
        <p><span class="font-semibold text-gray-700">Nomor Telepon:</span> {{ $order->phone }}</p>
    </div>

    <!-- Tabel Produk -->
    <h3 class="text-xl font-semibold mb-4 text-gray-700">🛍️ Daftar Produk</h3>
    <div class="overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200">
        <table class="w-full text-center table-auto">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama Produk</th>
                    <th class="px-4 py-3">Jumlah</th>
                    <th class="px-4 py-3">Harga Satuan</th>
                    <th class="px-4 py-3">Subtotal</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @foreach ($order->items as $index => $item)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">{{ $item->product->name ?? 'Produk tidak tersedia' }}</td>
                        <td class="px-4 py-3">{{ $item->quantity }}</td>
                        <td class="px-4 py-3">Rp{{ number_format($item->price) }}</td>
                        <td class="px-4 py-3">Rp{{ number_format($item->price * $item->quantity) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-100 font-semibold text-gray-800">
                <tr>
                    <td colspan="4" class="text-right px-4 py-3">Total:</td>
                    <td class="px-4 py-3">Rp{{ number_format($order->total_price) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Tombol Kembali -->
    <div class="mt-8 text-center">
        <a href="{{ url('/order') }}"
           class="inline-block bg-gray-800 hover:bg-black text-white px-5 py-2 rounded-full transition">
            ⬅️ Kembali ke Daftar Pesanan
        </a>
    </div>
</div>
@endsection
