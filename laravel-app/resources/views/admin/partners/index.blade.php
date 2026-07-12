@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">Partner</h1>
            <p class="text-sm text-gray-400">Kelola semua partner Anda</p>
        </div>

        <a href="{{ route('admin.partners.create') }}"
            class="px-4 py-2 bg-black text-white rounded-lg text-sm hover:bg-gray-800 transition">
            + Tambah Partner
        </a>
    </div>

    <!-- Filter -->
    <div class="flex gap-3">
        <form method="GET" action="{{ route('admin.partners.index') }}" class="flex-1 flex gap-3">
            <input type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari partner..."
                class="flex-1 px-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-1 focus:ring-black outline-none">
        </form>
    </div>

    <!-- List Partner -->
    <div class="space-y-4">

        @forelse($partners as $partner)
        <!-- Item -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 flex items-center justify-between hover:shadow-sm transition">

            <div class="flex items-center gap-4">
                <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center border border-gray-200 p-2">
                    <img src="{{ $partner->logo_url }}"
                        alt="Logo {{ $partner->name }}"
                        class="max-h-full max-w-full object-contain">
                </div>

                <div>
                    <h2 class="font-semibold text-gray-800">{{ $partner->name }}</h2>
                    <p class="text-xs text-gray-400">ID: #{{ str_pad($partner->id, 4, '0', STR_PAD_LEFT) }}</p>

                    <div class="flex gap-2 mt-2">
                        <span class="text-xs px-2 py-1 bg-blue-100 text-blue-600 rounded-full">
                            {{ $partner->created_at->format('d M Y') }}
                        </span>
                        <span class="text-xs px-2 py-1 bg-green-100 text-green-600 rounded-full">
                            Aktif
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('admin.partners.edit', $partner->id) }}"
                    class="p-2 text-gray-400 hover:text-black transition">
                    <i class="fa-solid fa-pen"></i>
                </a>
                <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST" class="inline"
                    onsubmit="return confirm('Yakin ingin menghapus partner ini?');">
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
            <p class="text-gray-500 mb-4">Tidak ada partner</p>
            <a href="{{ route('admin.partners.create') }}"
                class="inline-block px-4 py-2 bg-black text-white rounded-lg text-sm hover:bg-gray-800 transition">
                Tambah Partner Pertama
            </a>
        </div>
        @endforelse

    </div>

</div>

@endsection