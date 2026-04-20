@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">Kategori</h1>
            <p class="text-sm text-gray-400">Kelola kategori event</p>
        </div>

        <button
            class="px-4 py-2 bg-black text-white text-sm rounded-lg hover:bg-gray-800 transition shadow-sm">
            + Tambah
        </button>
    </div>

    <!-- Card -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm">

        <!-- Search -->
        <div class="p-5 border-b border-gray-100">
            <div class="relative">
                <input type="text"
                    placeholder="Cari kategori..."
                    class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:ring-1 focus:ring-black outline-none">
                
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-gray-400 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-4 text-left">No</th>
                        <th class="px-6 py-4 text-left">Kategori</th>
                        <th class="px-6 py-4 text-left">Event</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-5 text-gray-400">1</td>

                        <td class="px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-gray-100 rounded-lg flex items-center justify-center">
                                    🎵
                                </div>
                                <span class="font-medium text-gray-800">Musik</span>
                            </div>
                        </td>

                        <td class="px-6 py-5">
                            <span class="px-3 py-1 text-xs bg-gray-100 text-gray-600 rounded-full">
                                12 event
                            </span>
                        </td>

                        <td class="px-6 py-5 text-right space-x-3">
                            <button class="text-gray-400 hover:text-black transition">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button class="text-gray-300 hover:text-red-500 transition">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-5 text-gray-400">2</td>

                        <td class="px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-gray-100 rounded-lg flex items-center justify-center">
                                    🧠
                                </div>
                                <span class="font-medium text-gray-800">Workshop</span>
                            </div>
                        </td>

                        <td class="px-6 py-5">
                            <span class="px-3 py-1 text-xs bg-gray-100 text-gray-600 rounded-full">
                                8 event
                            </span>
                        </td>

                        <td class="px-6 py-5 text-right space-x-3">
                            <button class="text-gray-400 hover:text-black transition">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button class="text-gray-300 hover:text-red-500 transition">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-5 text-gray-400">3</td>

                        <td class="px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-gray-100 rounded-lg flex items-center justify-center">
                                    ⚽
                                </div>
                                <span class="font-medium text-gray-800">Olahraga</span>
                            </div>
                        </td>

                        <td class="px-6 py-5">
                            <span class="px-3 py-1 text-xs bg-gray-100 text-gray-600 rounded-full">
                                5 event
                            </span>
                        </td>

                        <td class="px-6 py-5 text-right space-x-3">
                            <button class="text-gray-400 hover:text-black transition">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button class="text-gray-300 hover:text-red-500 transition">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection