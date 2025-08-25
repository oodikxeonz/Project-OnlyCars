@extends('layouts.app')

@section('title', 'Edit Event - OnlyCars')

@section('content')
<h2 class="text-3xl font-extrabold mb-6 pb-2 bg-gradient-to-r from-yellow-400 to-cyan-400 bg-clip-text text-transparent">
    ✏️ Edit Event
</h2>

@if ($errors->any())
    <div class="mb-6 p-4 bg-red-900/40 border border-red-500 text-red-300 rounded-lg">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data"
      class="bg-gray-900/90 backdrop-blur-md p-6 rounded-2xl shadow-xl max-w-lg border border-gray-800">
    @csrf
    @method('PUT')

    <!-- Judul Event -->
    <label class="block mb-2 font-semibold text-gray-300">Judul Event</label>
    <input type="text" name="title" value="{{ old('title', $event->title) }}" required
        class="w-full mb-4 p-3 bg-gray-800 border border-gray-700 rounded-lg text-gray-200
               focus:ring-2 focus:ring-yellow-400 focus:outline-none transition">

    <!-- Tanggal -->
    <label class="block mb-2 font-semibold text-gray-300">Tanggal</label>
    <input type="date" name="date" value="{{ old('date', $event->date->format('Y-m-d')) }}" required
        class="w-full mb-4 p-3 bg-gray-800 border border-gray-700 rounded-lg text-gray-200
               focus:ring-2 focus:ring-cyan-400 focus:outline-none transition">

    <!-- Lokasi -->
    <label class="block mb-2 font-semibold text-gray-300">Lokasi</label>
    <input type="text" name="location" value="{{ old('location', $event->location) }}" required
        class="w-full mb-4 p-3 bg-gray-800 border border-gray-700 rounded-lg text-gray-200
               focus:ring-2 focus:ring-yellow-400 focus:outline-none transition">

    <!-- Deskripsi -->
    <label class="block mb-2 font-semibold text-gray-300">Deskripsi</label>
    <textarea name="description" rows="5"
        class="w-full mb-4 p-3 bg-gray-800 border border-gray-700 rounded-lg text-gray-200
               focus:ring-2 focus:ring-cyan-400 focus:outline-none transition">{{ old('description', $event->description) }}</textarea>

    <!-- Gambar -->
    <label class="block mb-2 font-semibold text-gray-300">Gambar</label>
    @if($event->cover_image)
        <div class="mb-3">
            <img src="{{ asset('storage/' . $event->cover_image) }}" alt="{{ $event->title }}" 
                 class="w-40 rounded-lg shadow-md hover:scale-105 transition duration-300">
        </div>
    @endif
    <input type="file" name="cover_image" accept="image/*"
        class="w-full mb-4 p-3 bg-gray-800 border border-gray-700 rounded-lg text-gray-200
               focus:ring-2 focus:ring-yellow-400 focus:outline-none transition">

    <div class="flex space-x-3">
        <button type="submit"
            class="px-6 py-2 rounded-lg font-semibold shadow-md 
                   bg-gradient-to-r from-yellow-400 to-cyan-400 text-gray-900
                   hover:scale-105 transition">
            💾 Simpan
        </button>
        <a href="{{ route('events.index') }}"
           class="px-6 py-2 rounded-lg font-semibold bg-gray-700 text-gray-200 hover:bg-gray-600 transition">
            ❌ Batal
        </a>
    </div>
</form>
@endsection
