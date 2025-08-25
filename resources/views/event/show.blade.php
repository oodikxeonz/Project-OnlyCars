@extends('layouts.app')

@section('title', 'Detail Event - OnlyCars')

@section('content')
<div class="max-w-3xl mx-auto bg-gray-900/90 backdrop-blur-md rounded-2xl shadow-xl border border-gray-800 overflow-hidden">
    @if($event->cover_image)
        <img src="{{ asset('storage/' . $event->cover_image) }}" 
             alt="{{ $event->title }}" 
             class="w-full h-72 object-cover hover:scale-105 transition duration-500">
    @endif

    <div class="p-6">
        <h1 class="text-3xl font-extrabold mb-6 bg-gradient-to-r from-cyan-400 to-yellow-400 bg-clip-text text-transparent">
            {{ $event->title }}
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="p-3 bg-gray-800/70 rounded-lg border border-gray-700 shadow-md">
                <p class="text-gray-400 text-sm">Tanggal</p>
                <p class="font-semibold text-cyan-400">{{ $event->date->format('d M Y') }}</p>
            </div>
            <div class="p-3 bg-gray-800/70 rounded-lg border border-gray-700 shadow-md">
                <p class="text-gray-400 text-sm">Lokasi</p>
                <p class="font-semibold text-yellow-400">{{ $event->location }}</p>
            </div>
        </div>

        <div class="mb-6">
            <h2 class="text-lg font-semibold text-gray-200 mb-2">Deskripsi</h2>
            <p class="text-gray-300 leading-relaxed">{{ $event->description }}</p>
        </div>

        <div class="flex space-x-3">
            <a href="{{ route('events.index') }}" 
               class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-gray-200 rounded-lg shadow transition">
                ⬅ Kembali
            </a>
            <a href="{{ route('events.edit', $event->id) }}" 
               class="px-4 py-2 bg-gradient-to-r from-yellow-400 to-cyan-400 text-gray-900 font-semibold rounded-lg shadow hover:scale-105 transition">
                ✏️ Edit
            </a>
        </div>
    </div>
</div>
@endsection
