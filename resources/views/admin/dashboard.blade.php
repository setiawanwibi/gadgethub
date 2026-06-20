@extends('layouts.admin')

@section('content')
<div class="p-4">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Selamat Datang, {{ auth()->user()->name }} 👋</h1>
        <p class="text-gray-600 mt-1">Anda sedang berada di panel Admin GadgetHub. Berikut ringkasan aktivitas hari ini:</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white shadow rounded p-4">
            <h2 class="text-lg font-semibold text-gray-700">Total Produk</h2>
            <p class="text-3xl font-bold text-red-500">{{ $totalProducts }}</p>
        </div>

        <div class="bg-white shadow rounded p-4">
            <h2 class="text-lg font-semibold text-gray-700">Pesanan Masuk</h2>
            <p class="text-3xl font-bold text-green-600">{{ $totalOrders }}</p>
        </div>

        <div class="bg-white shadow rounded p-4">
            <h2 class="text-lg font-semibold text-gray-700">Pengguna Terdaftar</h2>
            <p class="text-3xl font-bold text-blue-600">{{ $totalUsers }}</p>
        </div>
    </div>
</div>
@endsection
