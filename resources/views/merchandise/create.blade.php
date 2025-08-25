@extends('layouts.app')

@section('title', 'Tambah Merchandise - OnlyCars')

@section('content')
<div class="min-h-screen bg-gray-950 flex justify-center items-center p-6">
    <div class="bg-gray-900/90 backdrop-blur-lg rounded-2xl shadow-2xl border border-gray-800 w-full max-w-2xl p-8">

        <!-- Judul -->
        <h1 class="text-3xl font-extrabold mb-6 
                   bg-gradient-to-r from-yellow-400 to-cyan-400 bg-clip-text text-transparent border-b border-gray-700 pb-3">
            ➕ Tambah Merchandise
        </h1>

        <!-- Form -->
        <form action="{{ route('merchandise.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Nama Merchandise -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">Nama Merchandise</label>
                <input type="text" name="name" required
                       class="w-full px-4 py-2 bg-gray-800/70 border border-gray-700 rounded-lg text-gray-200 
                              focus:ring-2 focus:ring-yellow-400 focus:outline-none">
            </div>

            <!-- Harga -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">Harga</label>
                <input type="number" name="price" required
                       class="w-full px-4 py-2 bg-gray-800/70 border border-gray-700 rounded-lg text-gray-200 
                              focus:ring-2 focus:ring-yellow-400 focus:outline-none">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">Deskripsi</label>
                <textarea name="description" rows="4"
                          class="w-full px-4 py-2 bg-gray-800/70 border border-gray-700 rounded-lg text-gray-200 
                                 focus:ring-2 focus:ring-yellow-400 focus:outline-none"></textarea>
            </div>

            <!-- Foto -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">Foto Merchandise</label>
                <input type="file" name="image" accept="image/*"
                       class="block w-full text-sm text-gray-300 border border-gray-700 rounded-lg cursor-pointer 
                              bg-gray-800/70 focus:outline-none file:mr-4 file:py-2 file:px-4 
                              file:rounded-lg file:border-0 file:text-sm file:font-semibold
                              file:bg-yellow-400 file:text-gray-900 hover:file:bg-yellow-500 transition">
            </div>

            <!-- Tombol -->
            <div class="flex gap-4 pt-6">
                <button type="submit" 
                        class="px-6 py-2 rounded-lg font-semibold shadow-md
                               bg-gradient-to-r from-yellow-400 to-cyan-400 text-gray-900
                               hover:scale-105 transition">
                    💾 Simpan
                </button>
                <a href="{{ route('merchandise.index') }}" 
                   class="px-6 py-2 rounded-lg font-semibold
                          bg-gray-700 hover:bg-gray-600 text-gray-200 shadow-md transition">
                    ❌ Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
