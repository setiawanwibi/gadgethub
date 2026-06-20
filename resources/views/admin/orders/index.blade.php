@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6 text-gray-800">Daftar Pesanan</h1>

<div class="overflow-x-auto bg-white rounded-xl shadow-md">
    <table class="min-w-full text-sm text-left text-gray-700">
        <thead class="bg-red-600 text-white uppercase text-xs">
            <tr>
                <th class="px-4 py-3">ID Pesanan</th>
                <th class="px-4 py-3">ID Pelanggan</th>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Telepon</th>
                <th class="px-4 py-3">Alamat</th>
                <th class="px-4 py-3">Metode Bayar</th>
                <th class="px-4 py-3">Total Harga</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">
            @forelse ($orders as $order)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3 font-medium text-gray-800">{{ $order->id }}</td>
                <td class="px-4 py-3">{{ $order->user_id ?? '-' }}</td>
                <td class="px-4 py-3">{{ $order->user->name ?? $order->name }}</td>
                <td class="px-4 py-3">{{ $order->email }}</td>
                <td class="px-4 py-3">{{ $order->phone }}</td>
                <td class="px-4 py-3">{{ $order->address }}</td>
               <td class="px-6 py-4"> {{ $order->payment_type ? strtoupper($order->payment_type) : 'SNAP' }}</td>
                <td class="px-4 py-3 text-green-600 font-semibold">Rp{{ number_format($order->total_price) }}</td>
                <td class="px-4 py-3">{{ $order->created_at->format('d M Y') }}</td>
                <td class="px-4 py-3">
                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-blue-600 hover:underline">Lihat Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center py-6 text-gray-500">Belum ada pesanan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
