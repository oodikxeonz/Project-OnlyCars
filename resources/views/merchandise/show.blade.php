@extends('layouts.app')

@section('title', $merchandise->name . ' - OnlyCars')

@section('content')
<div class="min-h-screen bg-gray-950 flex justify-center items-center p-6">
    <div class="bg-gray-900/90 backdrop-blur-lg rounded-2xl shadow-2xl border border-gray-800 w-full max-w-2xl p-8">

        <!-- Nama Produk -->
        <h1 class="text-3xl font-extrabold mb-4 
                   bg-gradient-to-r from-yellow-400 to-cyan-400 bg-clip-text text-transparent">
            {{ $merchandise->name }}
        </h1>

        <!-- Harga -->
        <p class="mb-6">
            <span class="px-4 py-1 bg-yellow-400/20 text-yellow-300 rounded-full font-semibold">
                💰 Rp{{ number_format($merchandise->price, 0, ',', '.') }}
            </span>
        </p>

        <!-- Gambar -->
        <div class="mb-6">
            @if($merchandise->image)
                <img src="{{ asset('storage/' . $merchandise->image) }}" 
                     alt="{{ $merchandise->name }}" 
                     class="w-full max-h-[400px] object-cover rounded-xl border border-gray-700 shadow-lg hover:scale-105 transition">
            @else
                <p class="text-gray-400 italic">Tidak ada gambar</p>
            @endif
        </div>

        <!-- Deskripsi -->
        <div class="mb-8 bg-gray-800/70 p-4 rounded-lg border border-gray-700 text-gray-300">
            <strong class="text-yellow-400">Deskripsi:</strong>
            <p class="mt-2">{{ $merchandise->description ?: 'Tidak ada deskripsi.' }}</p>
        </div>

        <!-- Tombol -->
        <div class="flex gap-4">
            <a href="{{ route('merchandise.edit', $merchandise->id) }}" 
               class="px-5 py-2 rounded-lg font-semibold shadow-md
                      bg-gradient-to-r from-yellow-400 to-cyan-400 text-gray-900
                      hover:scale-105 transition">
               ✏️ Edit
            </a>

            <a href="{{ route('merchandise.index') }}" 
               class="px-5 py-2 rounded-lg font-semibold
                      bg-gray-700 hover:bg-gray-600 text-gray-200 shadow-md transition">
               ⬅️ Kembali
            </a>
        </div>
    </div>
</div>
@endsection
