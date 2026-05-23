@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">Kategori</h1>
            <p class="text-sm text-gray-400">Kelola semua kategori event</p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
            class="px-4 py-2 bg-black text-white rounded-lg text-sm hover:bg-gray-800 transition">
            + Tambah Kategori
        </a>
    </div>

    <!-- Filter -->
    <div class="flex gap-3">
        <form method="GET" action="{{ route('admin.categories') }}" class="flex-1 flex gap-3">
            <input type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kategori..."
                class="flex-1 px-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-1 focus:ring-black outline-none">
        </form>
    </div>

    <!-- List Kategori -->
    <div class="space-y-4">

        @forelse($categories as $category)
        <!-- Item -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 flex items-center justify-between hover:shadow-sm transition">

            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-lg flex items-center justify-center text-white text-2xl font-bold">
                    {{ substr($category->name, 0, 1) }}
                </div>

                <div>
                    <h2 class="font-semibold text-gray-800">{{ $category->name }}</h2>
                    <p class="text-xs text-gray-400">Slug: {{ $category->slug }}</p>

                    <div class="flex gap-2 mt-2">
                        <span class="text-xs px-2 py-1 bg-gray-100 rounded-full text-gray-600">
                            {{ $category->events()->count() }} event
                        </span>
                        <span class="text-xs px-2 py-1 bg-blue-100 text-blue-600 rounded-full">
                            {{ $category->created_at->format('d M Y') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('admin.categories.edit', $category->id) }}"
                    class="p-2 text-gray-400 hover:text-black transition">
                    <i class="fa-solid fa-pen"></i>
                </a>
                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline"
                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 text-gray-300 hover:text-red-500 transition">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center">
            <p class="text-gray-500 mb-4">Tidak ada kategori</p>
            <a href="{{ route('admin.categories.create') }}"
                class="inline-block px-4 py-2 bg-black text-white rounded-lg text-sm hover:bg-gray-800 transition">
                Tambah Kategori Pertama
            </a>
        </div>
        @endforelse

    </div>

</div>

@endsection