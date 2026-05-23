@extends('layouts.app')

@section('content')

    <section class="max-w-7xl mx-auto px-6 py-20 flex flex-col md:flex-row items-center gap-12">

        <div class="flex-1 space-y-8">

            <span
                class="inline-block px-4 py-1.5 bg-indigo-100 text-indigo-700 rounded-full text-sm font-bold uppercase tracking-wider">
                #1 Event Platform
            </span>

           
            <h1 class="text-5xl md:text-7xl font-extrabold leading-tight">
                Temukan & Pesan
                <span class="text-indigo-600">
                    Tiket Event
                </span>
                Impianmu.
            </h1>

            <p class="text-lg text-slate-500 max-w-lg leading-relaxed">
                Dari konser musik hingga workshop teknologi,
                semua ada di genggamanmu.
                Pesan aman & cepat dengan Midtrans.
            </p>

            <div class="flex flex-wrap gap-4">

                <a href="#events"
                    class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold text-lg shadow-xl shadow-indigo-200 hover:scale-105 hover:bg-indigo-700 transition-all duration-300 flex items-center gap-2">
                    <i class="fa-solid fa-arrow-right w-5 h-5"></i>

                    Mulai Jelajah
                </a>
                <a href="#"
                    class="px-8 py-4 border-2 border-slate-200 rounded-2xl font-bold text-lg hover:border-indigo-600 hover:text-indigo-600 hover:bg-indigo-50 transition-all duration-300 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info w-5 h-5"></i>
                    Cara Pesan
                </a>
            </div>
        </div>

        <div class="flex-1 relative">

            <div
                class="absolute -top-10 -left-10 w-64 h-64 bg-indigo-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
            </div>

            <div
                class="absolute -bottom-10 -right-10 w-64 h-64 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
            </div>

            <img src="{{ asset('assets/concert.png') }}" alt="Concert"
                class="rounded-[2rem] shadow-2xl relative z-10 w-full object-cover aspect-[4/5] object-center">

            <div class="absolute -bottom-6 -left-6 glass p-6 rounded-2xl shadow-xl z-20 border border-white">

                <div class="flex items-center gap-4">

                    <div
                        class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600">

                        <i class="fa-solid fa-check text-xl"></i>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500 font-bold uppercase">
                            Terverifikasi
                        </p>

                        <p class="font-bold">Pembayaran Aman via Midtrans</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="events" class="max-w-7xl mx-auto px-6 py-20">

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-12">

            <div>
                <h2 class="text-3xl font-extrabold mb-2">Event Terdekat</h2>

                <p class="text-slate-500 font-medium">Jangan sampai ketinggalan acara seru minggu ini!</p>
            </div>

            <div class="flex flex-wrap gap-3">

                <a href="/"
                    class="px-5 py-2.5 rounded-2xl font-semibold shadow-md transition-all duration-300

                    {{ !request('category')
                        ? 'bg-indigo-600 text-white shadow-indigo-200'
                        : 'bg-white border border-slate-200 text-slate-700 hover:bg-indigo-50 hover:border-indigo-300 hover:text-indigo-600'
                    }}">

                    Semua Kategori
                </a>

                @foreach($categories as $cat)

                    <a href="?category={{ $cat->slug }}"
                        class="px-5 py-2.5 rounded-2xl font-semibold shadow-sm transition-all duration-300

                        {{ request('category') == $cat->slug
                            ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 scale-105'
                            : 'bg-white border border-slate-200 text-slate-700 hover:bg-indigo-50 hover:border-indigo-300 hover:text-indigo-600 hover:-translate-y-0.5 hover:shadow-lg'
                        }}">

                        {{ $cat->name }}
                    </a>
                @endforeach

            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach($events as $event)

                <div
                    class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden">

                    <div class="relative overflow-hidden aspect-[3/4]">

                        <img src="https://placehold.co/200x600" alt="{{ $event->title }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">

                        <div
                            class="absolute top-4 left-4 px-3 py-1 bg-white/90 backdrop-blur rounded-lg text-xs font-bold uppercase text-indigo-600">

                            {{ $event->category->name }}
                        </div>
                    </div>

                    <div class="p-6">

                        <h3 class="text-xl font-bold mb-2 group-hover:text-indigo-600 transition">
                            {{ $event->title }}
                        </h3>

                        <div class="flex items-center gap-2 text-slate-500 text-sm mb-4">

                            <i class="fa-solid fa-clock w-4 h-4 text-center"></i>

                            <span>
                                {{ $event->date }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t">

                            <span class="text-2xl font-black text-indigo-600">
                                Rp {{ number_format($event->price, 0, ',', '.') }}
                            </span>

                            <a href="{{ route('events.show', $event->id) }}"
                                class="px-5 py-2 bg-indigo-50 text-indigo-600 rounded-xl font-bold hover:bg-indigo-600 hover:text-white transition-all duration-300 flex items-center gap-2">
                                <i class="fa-solid fa-eye w-4 h-4"></i>

                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Partners Section --}}
    <section class="py-24 relative overflow-hidden">
        <!-- Decorative Background -->
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-50 via-purple-50 to-pink-50"></div>
        
        <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-200 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob animation-delay-2000"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <!-- Header -->
            <div class="text-center mb-16">
                <div class="inline-block px-4 py-1.5 bg-indigo-100 text-indigo-700 rounded-full text-sm font-bold uppercase tracking-wider mb-4">
                    <i class="fa-solid fa-handshake mr-2"></i>Mitra Strategis
                </div>
                
                <h2 class="text-4xl md:text-5xl font-extrabold mb-4 bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600">
                    Dipercaya Oleh Ribuan Mitra
                </h2>
                
                <p class="text-xl text-slate-600 max-w-2xl mx-auto">
                    Kolaborasi dengan brand terkemuka untuk memberikan nilai terbaik kepada pengunjung acara Anda
                </p>
            </div>

            <!-- Partners Grid -->
            @if($partners->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($partners as $partner)
                <div class="group relative">
                    <!-- Card -->
                    <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <div class="relative bg-white rounded-2xl border border-slate-200 p-8 h-40 flex flex-col items-center justify-center shadow-sm hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                        <!-- Partner Logo Container -->
                        <div class="flex-1 flex items-center justify-center w-full mb-3">
                            <img src="{{ $partner->logo_url }}" 
                                 alt="{{ $partner->name }}"
                                 class="max-h-20 max-w-[90%] object-contain transition-all duration-300 group-hover:brightness-0 group-hover:invert"
                                 title="{{ $partner->name }}">
                        </div>
                        
                        <!-- Partner Name -->
                        <p class="text-sm font-semibold text-slate-800 text-center group-hover:text-white transition-colors duration-300 truncate px-2">
                            {{ $partner->name }}
                        </p>
                    </div>

                    <!-- Hover Highlight -->
                    <div class="absolute inset-0 rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 opacity-0 group-hover:opacity-5 transition-opacity duration-300"></div>
                </div>
                @endforeach
            </div>

            <!-- Stats Section Below Partners -->
            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6 bg-white rounded-2xl border border-slate-100 shadow-sm">
                    <div class="text-4xl font-black text-indigo-600 mb-2">{{ $partners->count() }}+</div>
                    <p class="text-slate-600 font-semibold">Partner Aktif</p>
                </div>
                
                <div class="text-center p-6 bg-white rounded-2xl border border-slate-100 shadow-sm">
                    <div class="text-4xl font-black text-purple-600 mb-2">500+</div>
                    <p class="text-slate-600 font-semibold">Event Diselenggarakan</p>
                </div>
                
                <div class="text-center p-6 bg-white rounded-2xl border border-slate-100 shadow-sm">
                    <div class="text-4xl font-black text-pink-600 mb-2">100K+</div>
                    <p class="text-slate-600 font-semibold">Pengunjung Puas</p>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="mt-16 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-3xl p-12 text-center">
                <h3 class="text-3xl font-bold text-white mb-4">Jadilah Partner Kami</h3>
                <p class="text-indigo-100 text-lg mb-8 max-w-2xl mx-auto">
                    Bergabunglah dengan ratusan mitra dan tingkatkan visibilitas brand Anda di platform kami
                </p>
                <a href="#" class="inline-block px-8 py-4 bg-white text-indigo-600 rounded-2xl font-bold text-lg hover:bg-slate-100 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105">
                    <i class="fa-solid fa-star mr-2"></i>Hubungi Kami Sekarang
                </a>
            </div>

            @else
            <div class="text-center py-20 bg-white rounded-3xl border border-slate-200">
                <div class="mb-4">
                    <i class="fa-solid fa-handshake text-5xl text-slate-300"></i>
                </div>
                <p class="text-xl text-slate-500 font-semibold">Belum ada partner yang ditampilkan</p>
                <p class="text-slate-400 mt-2">Partner akan segera bergabung dengan platform kami</p>
            </div>
            @endif
        </div>
    </section>

@endsection