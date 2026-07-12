<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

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

        // Generate Order ID
        $orderId = 'TRX-' . time() . '-' . strtoupper(Str::random(5));

        // Hitung Total Pembayaran
        $totalPrice = $event->price + 5000;

        // Simpan transaksi ke database
        $transaction = Transaction::create([
            'event_id'       => $event->id,
            'order_id'       => $orderId,
            'customer_name'  => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'total_price'    => $totalPrice,
            'status'         => 'pending',
            'snap_token'     => null,
        ]);

        // ============================
        // INTEGRASI SNAP MIDTRANS
        // ============================

        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $totalPrice,
            ],

            'customer_details' => [
                'first_name' => $request->customer_name,
                'email'      => $request->customer_email,
                'phone'      => $request->customer_phone,
            ],
        ];

        try {

            // Generate Snap Token
            $snapToken = Snap::getSnapToken($params);

            // Simpan Snap Token
            $transaction->update([
                'snap_token' => $snapToken,
            ]);

            // Kurangi stok tiket
            $event->decrement('stock');

            // Redirect ke halaman pembayaran
            return redirect()->route(
                'checkout.payment',
                $transaction->order_id
            );

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Gagal memproses pembayaran jaringan: ' . $e->getMessage()
            );

        }
    }

    /**
     * Halaman Payment Midtrans
     */
    public function payment($order_id)
    {
        // Mengambil daftar kategori untuk footer
        $categories = Category::all();

        $transaction = Transaction::with('event')
            ->where('order_id', $order_id)
            ->firstOrFail();

        return view(
            'checkout.payment',
            compact('transaction', 'categories')
        );
    }

    /**
     * Halaman Success
     */
    public function success($order_id)
    {
        // Mengambil daftar kategori untuk footer
        $categories = Category::all();

        $transaction = Transaction::where('order_id', $order_id)
            ->firstOrFail();

        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = false;

        try {

            $midtransStatus = \Midtrans\Transaction::status($order_id);

            if (in_array(
                $midtransStatus->transaction_status,
                ['capture', 'settlement']
            )) {

                $transaction->update([
                    'status' => 'success'
                ]);
            }

        } catch (\Exception $e) {

            return redirect()
                ->route('home')
                ->with(
                    'error',
                    'Transaksi tidak ditemukan atau gagal diproses oleh sistem pembayaran.'
                );
        }

        return view(
            'checkout.success',
            compact('transaction', 'categories')
        );
    }
}