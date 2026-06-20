@extends('layouts.admin')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">
    <h1 class="text-2xl font-bold mb-4">Daftar Pengguna</h1>

    <div class="overflow-x-auto rounded-xl shadow-lg">
        <table class="min-w-full text-sm bg-white">
            <thead class="bg-red-600 text-white uppercase text-xs">
                <tr class="text-left font-bold">
                    <th class="px-4 py-3 rounded-tl-xl">NO</th>
                    <th class="px-4 py-3">NAMA</th>
                    <th class="px-4 py-3">EMAIL</th>
                    <th class="px-4 py-3 rounded-tr-xl">TANGGAL DAFTAR</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 rounded-b-xl">
                @forelse ($users as $index => $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3">{{ $index + 1 }}</td>
                    <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                    <td class="px-4 py-3">{{ $user->email }}</td>
                    <td class="px-4 py-3">{{ $user->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-gray-500">Belum ada pengguna.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
