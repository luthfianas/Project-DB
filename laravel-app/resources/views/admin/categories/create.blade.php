@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.categories') }}" class="text-gray-400 hover:text-gray-600 transition">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">Tambah Kategori Baru</h1>
            <p class="text-sm text-gray-400">Isi form di bawah untuk menambahkan kategori baru</p>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8 max-w-2xl">

        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Name Field -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Musik, Workshop, Olahraga"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:ring-1 focus:ring-black focus:border-transparent outline-none transition @error('name') border-red-500 @enderror"
                    required>
                @error('name')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Button Group -->
            <div class="flex gap-3 pt-4">
                <button 
                    type="submit"
                    class="px-6 py-2.5 bg-black text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition shadow-sm">
                    <i class="fa-solid fa-check mr-2"></i>
                    Simpan Kategori
                </button>
                <a 
                    href="{{ route('admin.categories') }}"
                    class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                    <i class="fa-solid fa-times mr-2"></i>
                    Batal
                </a>
            </div>
        </form>

    </div>

</div>

@endsection
