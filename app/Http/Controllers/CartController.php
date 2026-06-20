<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // Tampilkan isi keranjang
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        // Ambil produk dari database berdasarkan id di cart
        $products = Product::whereIn('id', array_keys($cart))->get();

        return view('cart.index', compact('cart', 'products'));
    }

    // Tambah produk ke keranjang
    public function add(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        // Cek stok sebelum tambah
        if (isset($cart[$product->id])) {
            $newQty = $cart[$product->id] + $quantity;
        } else {
            $newQty = $quantity;
        }

        if ($newQty > $product->stock) {
            return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $cart[$product->id] = $newQty;
        $request->session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Hapus produk dari keranjang
    public function remove(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);
        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            $request->session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    // Checkout: kurangi stok produk dan kosongkan keranjang (contoh sederhana)
    public function checkout(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang kosong.');
        }

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if (!$product || $product->stock < $quantity) {
                return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
            }
        }

        // Kurangi stok produk
        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            $product->stock -= $quantity;
            $product->save();
        }

        // Kosongkan keranjang
        $request->session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Checkout berhasil. Terima kasih telah berbelanja!');
    }

    public function increase($id)
    {
        $cart = session()->get('cart', []);
        $cart[$id] = isset($cart[$id]) ? $cart[$id] + 1 : 1;
        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function decrease($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]--;
            if ($cart[$id] < 1) {
                unset($cart[$id]);
            }
        }
        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Jumlah produk berhasil dikurangi.');
    }
}