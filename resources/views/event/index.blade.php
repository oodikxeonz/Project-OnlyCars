@extends('layouts.app')

@section('title', 'Events - OnlyCars')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-yellow-400 bg-clip-text text-transparent">
        Daftar Event
    </h2>
    {{-- Tombol Tambah Event --}}
    <a href="{{ route('events.create') }}" 
       class="bg-gradient-to-r from-cyan-400 to-yellow-400 hover:scale-105 text-gray-900 px-5 py-2 rounded-xl font-semibold shadow-md transition">
        + Tambah Event
    </a>
</div>

@if(session('success'))
    <div class="mb-4 p-4 bg-green-500/20 border border-green-400 text-green-300 rounded-lg shadow-md">
        {{ session('success') }}
    </div>
@endif

<div class="overflow-x-auto bg-gray-900/90 backdrop-blur-md rounded-2xl shadow-xl border border-gray-800">
    <table class="min-w-full text-sm text-gray-200">
        <thead class="bg-gradient-to-r from-cyan-500 to-yellow-500 text-gray-900">
            <tr>
                <th class="px-6 py-3 text-left font-bold uppercase text-sm">Judul Event</th>
                <th class="px-6 py-3 text-left font-bold uppercase text-sm">Tanggal</th>
                <th class="px-6 py-3 text-left font-bold uppercase text-sm">Lokasi</th>
                <th class="px-6 py-3 text-left font-bold uppercase text-sm">Gambar</th> {{-- Kolom Baru --}}
                <th class="px-6 py-3 text-left font-bold uppercase text-sm">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @foreach($events as $event)
            <tr class="hover:bg-gray-800/70 hover:shadow-md hover:shadow-cyan-400/20 transition">
                <td class="px-6 py-3 font-semibold">{{ $event->title }}</td>
                <td class="px-6 py-3">{{ $event->date->format('d M Y') }}</td>
                <td class="px-6 py-3">{{ $event->location }}</td>
                <td class="px-6 py-3">
                    @if($event->cover_image)
                        <img src="{{ asset('storage/' . $event->cover_image) }}" 
                             alt="Gambar Event" 
                             class="h-16 w-24 object-cover rounded-lg shadow">
                    @else
                        <span class="text-gray-500 italic">Tidak ada gambar</span>
                    @endif
                </td>
                <td class="px-6 py-3 flex space-x-2">
                    <a href="{{ route('events.show', $event) }}" 
                       class="px-3 py-1 bg-cyan-500 hover:bg-cyan-600 text-white rounded-lg text-xs shadow transition">
                       Lihat
                    </a>
                    <a href="{{ route('events.edit', $event) }}" 
                       class="px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-black rounded-lg text-xs shadow transition">
                       Edit
                    </a>
                    <form action="{{ route('events.destroy', $event) }}" method="POST" 
                          onsubmit="return confirm('Yakin ingin menghapus event ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded-lg text-xs shadow transition">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
