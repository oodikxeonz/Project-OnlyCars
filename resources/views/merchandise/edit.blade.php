@extends('layouts.app')

@section('title', 'Edit Merchandise')

@section('content')
<div class="min-h-screen bg-gray-950 flex justify-center items-center p-6">
    <div class="bg-gray-900/90 backdrop-blur-md rounded-2xl shadow-2xl w-full max-w-2xl p-8 border border-gray-800">

        <!-- Judul -->
        <h2 class="text-3xl font-extrabold mb-6 bg-gradient-to-r from-yellow-400 to-cyan-400 bg-clip-text text-transparent">
            🛒 Edit Merchandise
        </h2>

        <!-- Form -->
        <form action="{{ route('merchandise.update', $merchandise->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Produk -->
            <div>
                <label for="name" class="block text-gray-300 font-semibold mb-2">Nama Produk</label>
                <input type="text" name="name" id="name" 
                    value="{{ old('name', $merchandise->name) }}"
                    class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200
                           focus:ring-2 focus:ring-yellow-400 focus:outline-none">
            </div>

            <!-- Harga -->
            <div>
                <label for="price" class="block text-gray-300 font-semibold mb-2">Harga</label>
                <input type="number" name="price" id="price" 
                    value="{{ old('price', $merchandise->price) }}"
                    class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200
                           focus:ring-2 focus:ring-cyan-400 focus:outline-none">
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-gray-300 font-semibold mb-2">Deskripsi</label>
                <textarea name="description" id="description" rows="4"
                    class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200
                           focus:ring-2 focus:ring-yellow-400 focus:outline-none">{{ old('description', $merchandise->description) }}</textarea>
            </div>

            <!-- Gambar -->
            <div>
                <label for="image_merch" class="block text-gray-300 font-semibold mb-2">Gambar</label>
                <input type="file" name="image_merch" id="image_merch"
                    class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200
                           focus:ring-2 focus:ring-cyan-400 focus:outline-none">

                @if ($merchandise->image_merch)
                    <div class="mt-4">
                        <p class="text-sm text-gray-400 mb-2">Gambar saat ini:</p>
                        <img src="{{ asset('storage/' . $merchandise->image_merch) }}" alt="Gambar Merchandise" 
                             class="h-40 rounded-lg shadow-md hover:scale-105 transition duration-300">
                    </div>
                @endif
            </div>

            <!-- Tombol -->
            <div class="flex justify-end gap-4">
                <a href="{{ route('merchandise.index') }}" 
                   class="px-5 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg text-gray-200 font-medium transition">
                    ❌ Batal
                </a>
                <button type="submit" 
                    class="px-5 py-2 rounded-lg font-semibold shadow-md
                           bg-gradient-to-r from-yellow-400 to-cyan-400 text-gray-900
                           hover:scale-105 transition">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
