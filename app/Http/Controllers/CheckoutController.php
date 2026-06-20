<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Midtrans\Snap;
use Midtrans\Config as MidtransConfig;

class CheckoutController extends Controller
{
    public function show()
    {
        $cart     = Session::get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get();

        return view('user.checkout', [
            'cart'     => $cart,
            'products' => $products,
            'user'     => Auth::user(),
        ]);
    }

    public function token(Request $request)
    {
        // Validasi input
        $request->validate([
            'name'    => 'required|string',
            'email'   => 'required|email',
            'phone'   => 'required|string',
            'address' => 'required|string',
        ]);

        // Ambil data keranjang
        $cart     = Session::get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get();

        // Cek stok produk
        foreach ($products as $p) {
            if ($cart[$p->id] > $p->stock) {
                return response()->json(['error' => "Stok produk {$p->name} tidak mencukupi."], 400);
            }
        }

        // Hitung total harga
        $total = 0;
        foreach ($products as $p) {
            $total += $p->price * $cart[$p->id];
        }

        // Simpan order (status pending)
        $order = Order::create([
            'user_id'        => Auth::id(),
            'name'           => $request->name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'payment_method' => 'snap',
            'total_price'    => $total,
            'payment_status' => 'pending',
        ]);

        // Simpan order items
        foreach ($products as $p) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $p->id,
                'quantity'   => $cart[$p->id],
                'price'      => $p->price,
            ]);
        }

        // Konfigurasi Midtrans
        MidtransConfig::$serverKey    = config('midtrans.server_key');
        MidtransConfig::$isProduction = false;
        MidtransConfig::$isSanitized  = true;
        MidtransConfig::$is3ds        = true;

        // Siapkan item details
        $items = [];
        foreach ($products as $p) {
            $items[] = [
                'id'       => (string)$p->id,
                'price'    => $p->price,
                'quantity' => $cart[$p->id],
                'name'     => mb_strimwidth($p->name, 0, 50, ''),
            ];
        }

        // Parameter Snap
        $params = [
            'transaction_details' => [
                'order_id'     => 'GH-' . $order->id . '-' . time(),
                'gross_amount' => $total,
            ],
            'customer_details' => [
                'first_name' => $order->name,
                'email'      => $order->email,
                'phone'      => $order->phone,
            ],
            'item_details' => $items
        ];

        // Ambil Snap token dari Midtrans
        $snapToken = Snap::getSnapToken($params);
        $order->snap_token = $snapToken;
        $order->save();

        // Kosongkan keranjang
        Session::forget('cart');

        // Return Snap token via JSON
        return response()->json([
            'snapToken' => $snapToken,
            'order_id'  => $order->id,
        ]);
    }
}
