@extends('layouts.admin')

@section('title', 'Laporan Transaksi - Admin')

@section('content')

<div class="p-6">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Laporan Transaksi
        </h2>
        <p class="text-slate-500">
            Pantau arus kas dan penjualan tiket Anda.
        </p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-left border-collapse">

                <thead class="bg-slate-50 text-slate-500 uppercase text-xs font-bold">

                    <tr>
                        <th class="px-8 py-4">Order ID</th>
                        <th class="px-8 py-4">Detail Pembeli</th>
                        <th class="px-8 py-4">Event</th>
                        <th class="px-8 py-4">Tanggal</th>
                        <th class="px-8 py-4">Status</th>
                        <th class="px-8 py-4 text-right">Total Tagihan</th>
                    </tr>

                </thead>

                <tbody class="divide-y">

                    @forelse($transactions as $trx)

                    <tr class="hover:bg-slate-50 transition">

                        <td class="px-8 py-6">
                            <span class="font-mono font-bold text-indigo-600">
                                {{ $trx->order_id }}
                            </span>
                        </td>

                        <td class="px-8 py-6">

                            <p class="font-bold text-slate-800">
                                {{ $trx->customer_name }}
                            </p>

                            <p class="text-xs text-slate-500">
                                {{ $trx->customer_email }}<br>
                                {{ $trx->customer_phone }}
                            </p>

                        </td>

                        <td class="px-8 py-6">
                            {{ $trx->event->title ?? '-' }}
                        </td>

                        <td class="px-8 py-6 text-sm text-slate-500">
                            {{ $trx->created_at->format('d M Y, H:i') }}
                        </td>

                        <td class="px-8 py-6">

                            @if($trx->status == 'Pending')

                                <span class="px-3 py-1 rounded-lg bg-orange-100 text-orange-700 text-xs font-bold">
                                    Pending
                                </span>

                            @else

                                <span class="px-3 py-1 rounded-lg bg-green-100 text-green-700 text-xs font-bold">
                                    {{ $trx->status }}
                                </span>

                            @endif

                        </td>

                        <td class="px-8 py-6 text-right font-bold">
                            Rp {{ number_format($trx->total_price,0,',','.') }}
                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6"
                            class="px-8 py-10 text-center text-slate-500">

                            Belum ada transaksi

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="px-8 py-5 border-t bg-slate-50">

            {{ $transactions->links() }}

        </div>

    </div>

</div>

@endsection