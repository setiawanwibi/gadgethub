@extends('layouts.app')

@section('title', 'Pembayaran Tertunda')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12 text-center">
    <h1 class="text-3xl font-bold text-yellow-500">⏳ Pembayaran Tertunda</h1>
    <p class="mt-4 text-lg">Pembayaran Anda sedang diproses. Silakan cek email atau Midtrans untuk menyelesaikannya.</p>
    <a href="{{ url('/') }}" class="mt-6 inline-block bg-blue-600 text-white px-6 py-2 rounded">Kembali ke Beranda</a>
</div>
@endsection
