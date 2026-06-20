@extends('layouts.app')

@section('title', 'Pembayaran Berhasil')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12 text-center">
    <h1 class="text-3xl font-bold text-green-600">🎉 Pembayaran Berhasil!</h1>
    <p class="mt-4 text-lg">Terima kasih telah melakukan pembelian di GadgetHub.</p>

    <div class="mt-6 flex justify-center space-x-4">
        <a href="{{ url('/') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow">
            Kembali ke Beranda
        </a>
        <a href="{{ route('order.index') }}" class="bg-gray-800 hover:bg-gray-900 text-white px-6 py-2 rounded shadow">
            Lihat Orderan
        </a>
    </div>
</div>
@endsection
