@extends('layouts.admin')

@section('content')
<div class="p-6">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Manajemen Event</h2>

        <a href="{{ route('admin.events.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-indigo-700 transition">
            Tambah Event
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white rounded-xl shadow">

        <table class="w-full">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-4 text-left">Poster</th>
                    <th class="p-4 text-left">Judul Event</th>
                    <th class="p-4 text-left">Kategori</th>
                    <th class="p-4 text-left">Tanggal</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($events as $event)

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-4">

                        @if($event->poster_path)

                            <img
                                src="{{ asset($event->poster_path) }}"
                                alt="{{ $event->title }}"
                                class="w-20 h-24 object-cover rounded-lg border">

                        @else

                            <img
                                src="https://placehold.co/100x120?text=No+Image"
                                class="w-20 h-24 object-cover rounded-lg border">

                        @endif

                    </td>

                    <td class="p-4 font-semibold">
                        {{ $event->title }}
                    </td>

                    <td class="p-4">
                        {{ $event->category->name ?? '-' }}
                    </td>

                    <td class="p-4">
                        {{ \Carbon\Carbon::parse($event->date)->format('d M Y H:i') }}
                    </td>

                    <td class="p-4">

                        <div class="flex gap-2 justify-center">

                            <a href="{{ route('admin.events.edit', $event->id) }}"
                                class="bg-blue-500 text-white px-3 py-2 rounded hover:bg-blue-600">
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.events.destroy', $event->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus event ini?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="5" class="text-center p-8 text-gray-500">
                        Belum ada data event.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">
        {{ $events->links() }}
    </div>

</div>
@endsection