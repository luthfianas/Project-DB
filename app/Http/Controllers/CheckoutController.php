<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout
     */
    public function create(Event $event)
    {
        $categories = Category::all();

        return view('checkout.create', compact('event', 'categories'));
    }

    /**
     * Menyimpan transaksi checkout
     */
    public function store(Request $request, Event $event)
    {
        // Validasi data pelanggan
        $request->validate([
            'customer_name'  => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
        ]);

        // Cek stok tiket
        if ($event->stock <= 0) {
            return back()->with('error', 'Mohon maaf, tiket untuk event ini sudah habis.');
        }

        // Generate Order ID unik
        $orderId = 'TRX-' . time() . '-' . strtoupper(Str::random(5));

        // Hitung total pembayaran
        $totalPrice = $event->price + 5000;

        // Simpan transaksi
        Transaction::create([
            'event_id'       => $event->id,
            'order_id'       => $orderId,
            'customer_name'  => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'total_price'    => $totalPrice,
            'status'         => 'Pending',
            'snap_token'     => null,
        ]);

        // Kurangi stok tiket
        $event->decrement('stock');

        // Redirect ke halaman utama
        return redirect()
            ->route('home')
            ->with('success', 'Pesanan berhasil dibuat!');
    }
}