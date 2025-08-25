@extends('layouts.app')

@section('title', 'Galeri - OnlyCars')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-yellow-400 bg-clip-text text-transparent">
        Galeri Foto
    </h1>
    <a href="{{ route('gallery.create') }}" 
       class="bg-gradient-to-r from-cyan-400 to-yellow-400 hover:scale-105 text-gray-900 px-5 py-2 rounded-xl font-semibold shadow-md transition">
        + Tambah Foto
    </a>
</div>

@if(session('success'))
    <div class="mb-4 p-4 bg-green-500/20 border border-green-400 text-green-300 rounded-lg shadow-md">
        {{ session('success') }}
    </div>
@endif

@if($galleries->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($galleries as $gallery)
            <div class="bg-gray-900/80 backdrop-blur-md rounded-xl shadow-lg border border-gray-700 overflow-hidden group hover:shadow-cyan-400/20 transition">
                <div class="relative overflow-hidden">
                    @if($gallery->image)
                        <img src="{{ asset('storage/' . $gallery->image) }}" 
                             alt="{{ $gallery->title }}" 
                             class="w-full h-56 sm:h-64 object-cover transform group-hover:scale-110 transition duration-500">
                    @else
                        <img src="https://via.placeholder.com/300x200" 
                             alt="Gambar" 
                             class="w-full h-56 sm:h-64 object-cover transform group-hover:scale-110 transition duration-500">
                    @endif
                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                        <span class="text-white text-sm font-semibold px-3 py-1 bg-cyan-500/70 rounded">
                            {{ $gallery->title }}
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <div class="flex space-x-2">
                        <a href="{{ route('gallery.show', $gallery->id) }}" 
                           class="px-3 py-1 text-sm bg-cyan-500 hover:bg-cyan-600 text-white rounded-lg shadow transition">Detail</a>
                        <a href="{{ route('gallery.edit', $gallery->id) }}" 
                           class="px-3 py-1 text-sm bg-yellow-400 hover:bg-yellow-500 text-black rounded-lg shadow transition">Edit</a>
                        <form action="{{ route('gallery.destroy', $gallery->id) }}" method="POST" 
                              onsubmit="return confirm('Yakin mau hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="px-3 py-1 text-sm bg-red-500 hover:bg-red-600 text-white rounded-lg shadow transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <p class="text-gray-500">Tidak ada foto.</p>
@endif
@endsection
