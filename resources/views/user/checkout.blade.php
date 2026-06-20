@extends('layouts.app')

@section('title', 'Checkout | GadgetHub')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">
    <h1 class="text-2xl font-bold mb-6">Checkout</h1>

    {{-- Error global --}}
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM checkout --}}
    <form id="checkout-form" class="space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold mb-1" for="name">Nama Lengkap</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="border p-2 rounded w-full">
            </div>
            <div>
                <label class="block font-semibold mb-1" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="border p-2 rounded w-full">
            </div>
            <div>
                <label class="block font-semibold mb-1" for="phone">Nomor Telepon</label>
                <input id="phone" name="phone" value="{{ old('phone') }}" required class="border p-2 rounded w-full">
            </div>
            <div class="md:col-span-2">
                <label class="block font-semibold mb-1" for="address">Alamat Lengkap</label>
                <textarea id="address" name="address" required class="border p-2 rounded w-full h-24 resize-none">{{ old('address') }}</textarea>
            </div>
        </div>

        <div class="text-right">
            <button type="submit" id="pay-button" class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700 transition">
                Bayar Sekarang
            </button>
        </div>
    </form>
</div>

{{-- Midtrans Snap JS --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
// Helper: ambil token CSRF
function csrfToken() { return document.querySelector('input[name="_token"]').value; }

// Submit form AJAX → dapatkan snapToken → buka Snap pop-up
const form = document.getElementById('checkout-form');
form.addEventListener('submit', async function (e) {
    e.preventDefault();

    const data = {
        _token : csrfToken(),
        name   : form.name.value,
        email  : form.email.value,
        phone  : form.phone.value,
        address: form.address.value,
    };

    try {
        const res = await fetch("{{ route('checkout.token') }}", {
            method : 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body   : JSON.stringify(data)
        });

        if (!res.ok) { throw await res.json(); }
        const json = await res.json();

        // Tampilkan Midtrans Snap pop-up
        snap.pay(json.snapToken, {
            onSuccess: function(result) {
                window.location.href = "{{ url('/payment/success') }}";
            },
            onPending: function(result) {
                window.location.href = "{{ url('/payment/pending') }}";
            },
            onError: function(result) {
                alert("Pembayaran gagal: " + result.status_message);
                location.reload();
            }
        });

        // Matikan tombol
        document.getElementById('pay-button').disabled = true;

    } catch (err) {
        alert(err.message || 'Terjadi kesalahan.');
    }
});
</script>
@endsection
