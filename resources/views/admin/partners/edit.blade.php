@extends('layouts.admin')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    
    {{-- Header & Navigation --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.partners.index') }}" class="inline-flex items-center text-sm text-indigo-600 hover:text-indigo-800 transition-colors mb-2 font-medium">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Daftar
            </a>
            <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Edit Partner</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui informasi atau logo partner kerjasama Anda.</p>
        </div>

        {{-- Status Badge (Optional) --}}
        <div class="hidden md:block">
            <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-bold rounded-full uppercase tracking-wider border border-amber-200">
                Mode Penyuntingan
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Form Section --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <form action="{{ route('admin.partners.update', $partner->id) }}" method="POST" class="p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Input Nama Partner --}}
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-semibold text-gray-700">Nama Partner</label>
                        <input type="text" 
                               name="name" 
                               id="name"
                               value="{{ old('name', $partner->name) }}"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all @error('name') border-red-500 @enderror"
                               placeholder="Masukkan nama partner"
                               required>
                        @error('name')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Input Logo URL --}}
                    <div class="space-y-2">
                        <label for="logo_url" class="block text-sm font-semibold text-gray-700">Logo URL</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400 group-focus-within:text-indigo-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                                </svg>
                            </div>
                            <input type="url" 
                                   name="logo_url" 
                                   id="logo_url"
                                   value="{{ old('logo_url', $partner->logo_url) }}"
                                   class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all @error('logo_url') border-red-500 @enderror"
                                   placeholder="https://example.com/logo.png"
                                   required>
                        </div>
                        @error('logo_url')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 flex items-center justify-end space-x-3 border-t border-gray-50">
                        <a href="{{ route('admin.partners.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 transition-colors">
                            Batal
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center px-8 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-lg shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Perbarui Data
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Preview Section --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-6">
                <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4 border-b border-gray-50 pb-2">Logo Saat Ini</h3>
                <div class="aspect-square bg-gray-50 rounded-lg border-2 border-dashed border-gray-200 flex flex-col items-center justify-center p-4">
                    @if($partner->logo_url)
                        <img src="{{ $partner->logo_url }}" alt="Current Logo" class="max-h-full max-w-full object-contain shadow-sm rounded">
                        <p class="mt-3 text-[10px] text-gray-400 break-all text-center px-2">{{ $partner->logo_url }}</p>
                    @else
                        <div class="text-center">
                            <svg class="w-12 h-12 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="mt-2 text-xs text-gray-400">Tidak ada logo</p>
                        </div>
                    @endif
                </div>
                <div class="mt-4 p-3 bg-indigo-50 rounded-lg">
                    <p class="text-[11px] text-indigo-700 leading-relaxed">
                        <span class="font-bold">Info:</span> Perubahan URL logo akan langsung terupdate di dashboard utama setelah Anda menekan tombol perbarui.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection