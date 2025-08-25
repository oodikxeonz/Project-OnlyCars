@extends('layouts.app')

@section('title', 'Edit Foto Galeri - OnlyCars')

@section('content')
<div class="min-h-screen bg-gray-950 flex justify-center items-center p-6">
    <div class="bg-gray-900/90 backdrop-blur-md rounded-2xl shadow-2xl w-full max-w-2xl p-8 border border-gray-800">

        <!-- Judul -->
        <h2 class="text-3xl font-extrabold mb-6 bg-gradient-to-r from-yellow-400 to-cyan-400 bg-clip-text text-transparent">
            🖼️ Edit Foto Galeri
        </h2>

        <!-- Error Handling -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500 text-red-400 rounded-lg">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Judul -->
            <div>
                <label for="title" class="block text-gray-300 font-semibold mb-2">Judul</label>
                <input type="text" name="title" id="title" 
                       value="{{ old('title', $gallery->title) }}" required
                       class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200
                              focus:ring-2 focus:ring-yellow-400 focus:outline-none">
            </div>

            <!-- Gambar -->
            <div>
                <label for="image" class="block text-gray-300 font-semibold mb-2">Gambar (kosongkan jika tidak diubah)</label>
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $gallery->image) }}" 
                         alt="{{ $gallery->title }}" 
                         class="w-48 h-32 object-cover rounded-lg border border-gray-700 shadow-md hover:scale-105 transition duration-300">
                </div>
                <input type="file" name="image" id="image" accept="image/*"
                       class="block w-full text-sm text-gray-400 
                              file:mr-4 file:py-2 file:px-4 
                              file:rounded-lg file:border-0 
                              file:font-semibold 
                              file:bg-yellow-400 file:text-gray-900 
                              hover:file:bg-yellow-500 transition">
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-gray-300 font-semibold mb-2">Deskripsi</label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200
                                 focus:ring-2 focus:ring-cyan-400 focus:outline-none">{{ old('description', $gallery->description) }}</textarea>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end gap-4">
                <a href="{{ route('gallery.index') }}" 
                   class="px-5 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg text-gray-200 font-medium transition">
                    ❌ Batal
                </a>
                <button type="submit" 
                        class="px-5 py-2 rounded-lg font-semibold shadow-md
                               bg-gradient-to-r from-yellow-400 to-cyan-400 text-gray-900
                               hover:scale-105 transition">
                    💾 Update
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
