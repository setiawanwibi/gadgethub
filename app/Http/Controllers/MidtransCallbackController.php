<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransCallbackController extends Controller
{
    public function handle(Request $request)
    {
        // Konfigurasi Midtrans
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        // Ambil notifikasi dari Midtrans
        $notif = new Notification();

        // Ambil ID asli (GH-{id}-{timestamp} → ambil id)
        preg_match('/GH-(\d+)-/', $notif->order_id, $matches);
        $orderId = $matches[1] ?? null;

        if (!$orderId) {
            return response()->json(['message' => 'Invalid order ID'], 400);
        }

        $order = Order::find($orderId);
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // Ambil tipe pembayaran detail (bank, qris, gopay, dll)
        $paymentType = $notif->payment_type;
        if ($paymentType === 'bank_transfer' && isset($notif->va_numbers[0]->bank)) {
            $paymentType = $notif->va_numbers[0]->bank;
        }

        $order->payment_type = $paymentType;

        // Ambil status transaksi Midtrans
        $status = $notif->transaction_status;

        if ($status === 'capture' || $status === 'settlement') {
            if ($order->payment_status !== 'paid') {
                $order->payment_status = 'paid';
                $order->save();

                // Kurangi stok produk
                foreach ($order->items as $item) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $product->stock -= $item->quantity;
                        $product->save();
                    }
                }
            }
        } elseif (in_array($status, ['cancel', 'deny', 'expire'])) {
            $order->payment_status = 'failed';
        } elseif ($status === 'pending') {
            $order->payment_status = 'pending';
        }

        $order->save();

        return response()->json(['message' => 'Notification processed']);
    }
}
