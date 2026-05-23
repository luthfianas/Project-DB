@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">Kategori</h1>
            <p class="text-sm text-gray-400">Kelola kategori event</p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
            class="px-4 py-2 bg-black text-white text-sm rounded-lg hover:bg-gray-800 transition shadow-sm">
            + Tambah
        </a>
    </div>

    <!-- Card -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm">

        <!-- Search -->
        <div class="p-5 border-b border-gray-100">
            <form method="GET" action="{{ route('admin.categories') }}" class="relative">
                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kategori..."
                    class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:ring-1 focus:ring-black outline-none">
                
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-gray-400 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-4 text-left">No</th>
                        <th class="px-6 py-4 text-left">Nama Kategori</th>
                        <th class="px-6 py-4 text-left">Jumlah Event</th>
                        <th class="px-6 py-4 text-left">Dibuat</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($categories as $category)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-5 text-gray-400">{{ $loop->iteration }}</td>

                        <td class="px-6 py-5">
                            <span class="font-medium text-gray-800">{{ $category->name }}</span>
                        </td>

                        <td class="px-6 py-5">
                            <span class="px-3 py-1 text-xs bg-gray-100 text-gray-600 rounded-full">
                                {{ $category->events()->count() }} event
                            </span>
                        </td>

                        <td class="px-6 py-5 text-gray-600">
                            {{ $category->created_at->format('d M Y') }}
                        </td>

                        <td class="px-6 py-5 text-right space-x-3">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-gray-400 hover:text-black transition inline-block">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-300 hover:text-red-500 transition">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            Tidak ada kategori. <a href="{{ route('admin.categories.create') }}" class="text-black font-medium hover:underline">Tambah sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection