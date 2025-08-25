@extends('layouts.app')

@section('title', $gallery->title . ' - OnlyCars')

@section('content')
<div class="min-h-screen bg-gray-950 flex justify-center items-center p-6">
    <div class="bg-gray-900/90 backdrop-blur-lg rounded-2xl shadow-2xl border border-gray-800 w-full max-w-3xl p-8">

        <!-- Judul -->
        <h1 class="text-3xl font-extrabold mb-6 pb-2 border-b border-gray-700
                   bg-gradient-to-r from-yellow-400 to-cyan-400 bg-clip-text text-transparent">
            {{ $gallery->title }}
        </h1>

        <!-- Gambar -->
        <div class="mb-6">
            <img src="{{ asset('storage/' . $gallery->image) }}" 
                 alt="{{ $gallery->title }}" 
                 class="w-full max-h-[500px] object-cover rounded-xl shadow-lg border border-gray-700 hover:scale-105 transition duration-300">
        </div>

        <!-- Deskripsi -->
        <div class="mb-8 bg-gray-800/70 p-4 rounded-lg border border-gray-700 text-gray-300">
            <strong class="text-yellow-400">Deskripsi:</strong>
            <p class="mt-2">{{ $gallery->description ?: 'Tidak ada deskripsi.' }}</p>
        </div>

        <!-- Tombol -->
        <div class="flex flex-wrap gap-4">
            <!-- Edit -->
            <a href="{{ route('gallery.edit', $gallery->id) }}" 
               class="px-5 py-2 rounded-lg font-semibold shadow-md
                      bg-gradient-to-r from-yellow-400 to-cyan-400 text-gray-900
                      hover:scale-105 transition">
               ✏️ Edit
            </a>

            <!-- Hapus -->
            <form action="{{ route('gallery.destroy', $gallery->id) }}" method="POST" 
                  onsubmit="return confirm('Yakin mau hapus?')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                    class="px-5 py-2 rounded-lg font-semibold
                           bg-red-600 hover:bg-red-700 text-white shadow-md
                           hover:scale-105 transition">
                    🗑️ Hapus
                </button>
            </form>

            <!-- Kembali -->
            <a href="{{ route('gallery.index') }}" 
               class="px-5 py-2 rounded-lg font-semibold
                      bg-gray-700 hover:bg-gray-600 text-gray-200 shadow-md transition">
               ⬅️ Kembali
            </a>
        </div>
    </div>
</div>
@endsection
