<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white font-sans">

<div class="max-w-5xl mx-auto p-8">
    <h1 class="text-2xl font-bold text-red-600 border-b-4 border-gray-400 inline-block mb-8">Edit Produk</h1>

    @if ($errors->any())
        <div class="mb-4 text-red-500">
            <ul class="list-disc pl-6">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="editProductForm" action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-10">
        @csrf
        @method('PUT')

        <!-- Kiri: Isian Produk -->
        <div class="space-y-6">
            <!-- Nama Produk -->
            <div>
                <label for="name" class="block text-sm text-gray-500 mb-1">Nama Produk</label>
                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" placeholder="Contoh: Televisi LED 32 Inch" class="w-full border-b border-gray-400 focus:outline-none py-1" required>
            </div>

            <!-- Kategori -->
            <div>
                <label for="category" class="block text-sm text-gray-500 mb-1">Kategori</label>
                <select name="category" id="category" class="w-full border-b border-gray-400 focus:outline-none py-1 text-gray-700" required>
                    <option value="" disabled>Pilih Kategori</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item }}" {{ old('category', $product->category) == $item ? 'selected' : '' }}>{{ $item }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Harga -->
            <div>
                <label for="price" class="block text-sm text-gray-500 mb-1">Harga</label>
                <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" placeholder="Contoh: 2000000" class="w-full border-b border-gray-400 focus:outline-none py-1" required>
            </div>

            <!-- Stok -->
            <div>
                <label for="stock" class="block text-sm text-gray-500 mb-1">Stok</label>
                <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" placeholder="Contoh: 15" class="w-full border-b border-gray-400 focus:outline-none py-1" required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-sm text-gray-500 mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="3" placeholder="Contoh: Televisi LED dengan resolusi Full HD dan port HDMI." class="w-full border-b border-gray-400 focus:outline-none py-1" required>{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Tombol Kembali & Update -->
            <div class="flex justify-end gap-4 mt-6">
                <a href="{{ route('products.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-full hover:bg-gray-400 transition">Kembali</a>
                <button form="editProductForm" type="submit" class="bg-black text-white px-6 py-2 rounded-full">Update</button>
            </div>
        </div>

        <!-- Kanan: Upload Gambar -->
        <div class="flex flex-col justify-center items-center bg-gray-300 rounded-lg h-64 relative overflow-hidden">
            <label for="image" class="bg-gray-700 text-white px-4 py-2 text-sm rounded-md cursor-pointer z-10">Upload Gambar</label>
            <input type="file" name="image" id="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">

            @if ($product->image)
                <img id="imagePreview" src="{{ asset('storage/' . $product->image) }}" alt="Preview Gambar" class="absolute h-full object-contain">
            @else
                <img id="imagePreview" src="#" alt="Preview Gambar" class="absolute h-full object-contain hidden">
            @endif
        </div>
    </form>
</div>

<script>
    // Preview image sebelum submit (jika upload baru)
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
