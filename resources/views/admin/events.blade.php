@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">Event</h1>
            <p class="text-sm text-gray-400">Kelola semua event Anda</p>
        </div>

        <button class="px-4 py-2 bg-black text-white rounded-lg text-sm hover:bg-gray-800 transition">
            + Tambah Event
        </button>
    </div>

    <!-- Filter -->
    <div class="flex gap-3">
        <input type="text" placeholder="Cari event..."
            class="flex-1 px-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-1 focus:ring-black outline-none">

        <select class="px-4 py-2 border border-gray-200 rounded-lg text-sm">
            <option>Semua</option>
            <option>Musik</option>
            <option>Workshop</option>
        </select>
    </div>

    <!-- List Event -->
    <div class="space-y-4">

        <!-- Item -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 flex items-center justify-between hover:shadow-sm transition">

            <div class="flex items-center gap-4">
                <img src="{{ asset('assets/concert.png') }}"
                    class="w-16 h-20 object-cover rounded-lg">

                <div>
                    <h2 class="font-semibold text-gray-800">Jazz Night 2024</h2>
                    <p class="text-xs text-gray-400">Musik • 16 Nov 2024</p>

                    <div class="flex gap-2 mt-2">
                        <span class="text-xs px-2 py-1 bg-gray-100 rounded-full text-gray-600">
                            42 / 100 tiket
                        </span>
                        <span class="text-xs px-2 py-1 bg-green-100 text-green-600 rounded-full">
                            Aktif
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-6">

                <div class="text-right">
                    <p class="font-semibold text-gray-800">Rp 150.000</p>
                    <p class="text-xs text-gray-400">per tiket</p>
                </div>

                <div class="flex gap-2">
                    <button class="p-2 text-gray-400 hover:text-black transition">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button class="p-2 text-gray-300 hover:text-red-500 transition">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>

            </div>
        </div>

        <!-- Item -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 flex items-center justify-between hover:shadow-sm transition">

            <div class="flex items-center gap-4">
                <img src="{{ asset('assets/workshop.png') }}"
                    class="w-16 h-20 object-cover rounded-lg">

                <div>
                    <h2 class="font-semibold text-gray-800">AI & Future Workshop</h2>
                    <p class="text-xs text-gray-400">Tech • 26 Oct 2024</p>

                    <div class="flex gap-2 mt-2">
                        <span class="text-xs px-2 py-1 bg-gray-100 rounded-full text-gray-600">
                            12 / 50 tiket
                        </span>
                        <span class="text-xs px-2 py-1 bg-yellow-100 text-yellow-600 rounded-full">
                            Hampir Habis
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-6">

                <div class="text-right">
                    <p class="font-semibold text-gray-800">Rp 50.000</p>
                    <p class="text-xs text-gray-400">per tiket</p>
                </div>

                <div class="flex gap-2">
                    <button class="p-2 text-gray-400 hover:text-black transition">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button class="p-2 text-gray-300 hover:text-red-500 transition">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>

            </div>
        </div>

    </div>

</div>

@endsection