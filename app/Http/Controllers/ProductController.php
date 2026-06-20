<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = ['Smartphone', 'Computers', 'Monitor', 'Television'];
        $filter = $request->query('category');

        if ($filter && in_array($filter, $categories)) {
            $products = Product::where('category', $filter)->latest()->get();
        } else {
            $products = Product::latest()->get();
            $filter = null;
        }

        return view('admin.product.index', compact('products', 'filter', 'categories'));
    }

    public function create()
    {
        $categories = ['Smartphone', 'Computers', 'Monitor', 'Television'];
        return view('admin.product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|in:Smartphone,Computers,Monitor,Television',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath,
        ]);

        return redirect()->route('products.index')->with('status', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = ['Smartphone', 'Computers', 'Monitor', 'Television'];
        return view('admin.product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|in:Smartphone,Computers,Monitor,Television',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->only(['name', 'category', 'description', 'price', 'stock']);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('status', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        // Hapus gambar dari storage jika ada
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return back()->with('status', 'Produk berhasil dihapus!');
    }

    public function showToUser()
    {
        $products = Product::all();
        return view('user.product', compact('products'));
    }

    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        $currentQty = $cart[$id] ?? 0;
        $newQty = $currentQty + 1;

        if ($newQty > $product->stock) {
            return redirect()->back()->with('error', 'Stok produk ' . $product->name . ' tidak mencukupi.');
        }

        $cart[$id] = $newQty;
        session()->put('cart', $cart);

        return redirect()->back()->with('success', $product->name . ' berhasil ditambahkan ke keranjang!');
    }
}
