@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <h2 class="text-3xl font-bold mb-6 text-gray-800">📦 Pesanan Saya</h2>

    <div class="bg-white shadow-xl rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-center">
            <thead class="bg-red-600 text-white uppercase text-sm tracking-wider">
                <tr>
                    <th class="px-6 py-4">ID Pesanan</th>
                    <th class="px-6 py-4">Tanggal</th>
                    <th class="px-6 py-4">Total Harga</th>
                    <th class="px-6 py-4">Metode Bayar</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse ($orders as $order)
                    <tr class="hover:bg-gray-50 transition duration-200">
                        <td class="px-6 py-4 text-gray-800 font-semibold">{{ $order->id }}</td>
                        <td class="px-6 py-4">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-green-700 font-semibold">
                            Rp{{ number_format($order->total_price) }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $order->payment_type ? strtoupper($order->payment_type) : 'SNAP' }}
                        </td>
                        <td class="px-6 py-4">
                            @if ($order->payment_status === 'paid')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">Sudah Dibayar</span>
                            @elseif ($order->payment_status === 'shipped')
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">Dikirim</span>
                            @elseif ($order->payment_status === 'pending')
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold">Menunggu</span>
                            @else
                                <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm italic">Belum Dibayar</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ url('/order/' . $order->id) }}"
                               class="inline-flex items-center gap-2 bg-blue-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                🔍 <span>Lihat</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-gray-500 italic">Belum ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
