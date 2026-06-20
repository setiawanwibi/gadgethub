<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white font-sans">

<div class="max-w-5xl mx-auto p-8">
    <h1 class="text-2xl font-bold text-red-600 border-b-4 border-gray-400 inline-block mb-8">Produk Baru</h1>

    @if ($errors->any())
        <div class="mb-4 text-red-500">
            <ul class="list-disc pl-6">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="productForm" action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-10">
        @csrf

        <!-- Kiri: Isian Produk -->
        <div class="space-y-6">
            <!-- Nama Produk -->
            <div>
                <label class="block text-sm text-gray-500 mb-1" for="name">Nama Produk</label>
                <input type="text" name="name" id="name" placeholder="Contoh: Televisi LED 32 Inch" class="w-full border-b border-gray-400 focus:outline-none py-1" required>
            </div>

            <!-- Kategori -->
            <div>
                <label class="block text-sm text-gray-500 mb-1" for="category">Kategori</label>
                <select name="category" id="category" class="w-full border-b border-gray-400 focus:outline-none py-1 text-gray-700" required>
                    <option value="" disabled selected>Pilih Kategori</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item }}">{{ $item }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Harga -->
            <div>
                <label class="block text-sm text-gray-500 mb-1" for="price">Harga</label>
                <input type="number" name="price" id="price" placeholder="Contoh: 2000000" class="w-full border-b border-gray-400 focus:outline-none py-1" required>
            </div>

            <!-- Stok -->
            <div>
                <label class="block text-sm text-gray-500 mb-1" for="stock">Stok</label>
                <input type="number" name="stock" id="stock" placeholder="Contoh: 15" class="w-full border-b border-gray-400 focus:outline-none py-1" required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm text-gray-500 mb-1" for="description">Deskripsi</label>
                <textarea name="description" id="description" rows="3" placeholder="Contoh: Televisi LED dengan resolusi Full HD dan port HDMI." class="w-full border-b border-gray-400 focus:outline-none py-1" required></textarea>
            </div>

            <!-- Tombol Kembali & Simpan -->
            <div class="flex justify-end gap-4 mt-6">
                <a href="{{ route('products.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-full hover:bg-gray-400 transition">Kembali</a>
                <button type="submit" class="bg-black text-white px-6 py-2 rounded-full">Simpan</button>
            </div>
        </div>

        <!-- Kanan: Upload Gambar -->
        <div class="flex flex-col justify-center items-center bg-gray-300 rounded-lg h-64 relative overflow-hidden">
            <label for="image" class="bg-gray-700 text-white px-4 py-2 text-sm rounded-md cursor-pointer z-10">Upload Gambar</label>
            <input type="file" name="image" id="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required>

            {{-- Preview (optional, pakai JS nanti) --}}
            <img id="imagePreview" src="#" alt="Preview Gambar" class="absolute h-full object-contain hidden">
        </div>
    </form>
</div>

<script>
    // Optional: Preview image sebelum submit
    document.getElementById("image").addEventListener("change", function(event) {
        const [file] = event.target.files;
        if (file) {
            const preview = document.getElementById("imagePreview");
            preview.src = URL.createObjectURL(file);
            preview.classList.remove("hidden");
        }
    });
</script>

</body>
</html>
