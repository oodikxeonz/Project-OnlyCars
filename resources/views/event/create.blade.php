@extends('layouts.app')

@section('title', 'Tambah Event - OnlyCars')

@section('content')
<div class="min-h-screen bg-gray-950 flex justify-center items-center p-6">
    <div class="bg-gray-900/90 backdrop-blur-lg rounded-2xl shadow-2xl border border-gray-800 w-full max-w-2xl p-8">

        <!-- Judul -->
        <h2 class="text-3xl font-extrabold mb-6 
                   bg-gradient-to-r from-yellow-400 to-cyan-400 bg-clip-text text-transparent border-b border-gray-700 pb-3">
            🏎️ Tambah Event Baru
        </h2>

        <!-- Error Alert -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-900/50 border border-red-700 text-red-300 rounded-lg">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Judul Event -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">Judul Event</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                    class="w-full px-4 py-2 bg-gray-800/70 border border-gray-700 rounded-lg text-gray-200 
                           focus:ring-2 focus:ring-yellow-400 focus:outline-none">
            </div>

            <!-- Tanggal -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">Tanggal</label>
                <input type="date" name="date" value="{{ old('date') }}" required
                    class="w-full px-4 py-2 bg-gray-800/70 border border-gray-700 rounded-lg text-gray-200 
                           focus:ring-2 focus:ring-yellow-400 focus:outline-none">
            </div>

            <!-- Lokasi -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">Lokasi</label>
                <input type="text" name="location" value="{{ old('location') }}" required
                    class="w-full px-4 py-2 bg-gray-800/70 border border-gray-700 rounded-lg text-gray-200 
                           focus:ring-2 focus:ring-yellow-400 focus:outline-none">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">Deskripsi</label>
                <textarea name="description" rows="5" required
                    class="w-full px-4 py-2 bg-gray-800/70 border border-gray-700 rounded-lg text-gray-200 
                           focus:ring-2 focus:ring-yellow-400 focus:outline-none">{{ old('description') }}</textarea>
            </div>

            <!-- Gambar Cover -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">Gambar Cover</label>
                <input type="file" name="cover_image" accept="image/*"
                    class="block w-full text-sm text-gray-300 border border-gray-700 rounded-lg cursor-pointer 
                           bg-gray-800/70 focus:outline-none file:mr-4 file:py-2 file:px-4 
                           file:rounded-lg file:border-0 file:text-sm file:font-semibold
                           file:bg-yellow-400 file:text-gray-900 hover:file:bg-yellow-500 transition">
            </div>

            <!-- Tombol -->
            <div class="flex justify-end gap-4 pt-4">
                <a href="{{ route('events.index') }}" 
                   class="px-6 py-2 rounded-lg font-semibold
                          bg-gray-700 hover:bg-gray-600 text-gray-200 shadow-md transition">
                    ❌ Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 rounded-lg font-semibold shadow-md
                               bg-gradient-to-r from-yellow-400 to-cyan-400 text-gray-900
                               hover:scale-105 transition">
                    💾 Simpan Event
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
