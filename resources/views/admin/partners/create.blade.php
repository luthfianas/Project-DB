@extends('layouts.admin')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    
    {{-- Header & Breadcrumb --}}
    <div class="mb-8">
        <a href="{{ route('admin.partners.index') }}" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 transition-colors mb-2">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Partner
        </a>
        <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Tambah Partner Baru</h1>
        <p class="text-sm text-gray-500 mt-1">Masukkan informasi detail mitra kerjasama baru di bawah ini.</p>
    </div>

    <div class="max-w-2xl"> {{-- Membatasi lebar form agar tidak terlalu lebar di layar besar --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            
            <form action="{{ route('admin.partners.store') }}" method="POST" class="p-8 space-y-6">
                @csrf

                {{-- Input Nama Partner --}}
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-semibold text-gray-700">
                        Nama Partner <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" 
                               name="name" 
                               id="name"
                               value="{{ old('name') }}"
                               placeholder="Contoh: PT. Teknologi Maju"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all placeholder:text-gray-400 @error('name') border-red-500 @enderror"
                               required>
                    </div>
                    @error('name')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input Logo URL --}}
                <div class="space-y-2">
                    <label for="logo_url" class="block text-sm font-semibold text-gray-700">
                        Logo URL <span class="text-red-500">*</span>
                    </label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400 group-focus-within:text-blue-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                            </svg>
                        </div>
                        <input type="url" 
                               name="logo_url" 
                               id="logo_url"
                               value="{{ old('logo_url') }}"
                               placeholder="https://example.com/logo.png"
                               class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all placeholder:text-gray-400 @error('logo_url') border-red-500 @enderror"
                               required>
                    </div>
                    <p class="text-[11px] text-gray-400">Gunakan link langsung (Direct Link) menuju gambar logo.</p>
                    @error('logo_url')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <hr class="border-gray-100 my-2">

                {{-- Action Buttons --}}
                <div class="flex items-center justify-end space-x-3 pt-2">
                    <button type="reset" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 transition-colors">
                        Reset
                    </button>
                    <button type="submit" 
                            class="inline-flex items-center px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow-md hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                        </svg>
                        Simpan Partner
                    </button>
                </div>
            </form>

        </div>
        
        {{-- Tips Section --}}
        <div class="mt-6 flex items-start p-4 bg-blue-50 rounded-lg border border-blue-100">
            <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-xs text-blue-700 leading-relaxed">
                <strong>Tips:</strong> Pastikan Logo Partner memiliki aspek rasio yang konsisten (disarankan 1:1 atau 3:2) dengan latar belakang transparan (.png) agar terlihat profesional di halaman utama.
            </p>
        </div>
    </div>
</div>
@endsection