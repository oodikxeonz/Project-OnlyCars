@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-r from-gray-900 via-gray-800 to-black text-white px-6 py-16 md:px-20 md:py-28 rounded-3xl mb-16 shadow-2xl overflow-hidden bg-cover bg-center"
     style="background-image: url('{{ asset('storage/events/heroa.jpg') }}');">
    <div class="absolute inset-0 bg-black/60"></div> <!-- overlay biar teks tetap kebaca -->

    <div class="relative z-10 animate-fadeIn">
        <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight">
            Selamat Datang di <span class="bg-gradient-to-r from-cyan-400 to-yellow-400 bg-clip-text text-transparent drop-shadow-md">OnlyCars</span>
        </h1>
        <p class="text-lg md:text-xl text-gray-300 max-w-3xl">
            Komunitas otomotif resmi untuk berbagi informasi event, dokumentasi galeri, dan penjualan merchandise eksklusif bagi para pecinta otomotif.
        </p>
        <div class="mt-8">
            <a href="#event" class="px-6 py-3 bg-gradient-to-r from-cyan-400 to-yellow-400 text-gray-900 font-bold rounded-xl shadow-lg hover:scale-105 transition">
                Jelajahi Sekarang
            </a>
        </div>
    </div>

    <div class="absolute -top-20 -right-20 w-96 h-96 bg-cyan-400 opacity-10 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-20 -left-20 w-96 h-96 bg-yellow-400 opacity-10 rounded-full blur-3xl"></div>
</div>
<!-- Event Terbaru -->
<h2 id="event" class="text-3xl font-bold mb-8 border-b-4 border-cyan-400 inline-block pb-2">🚗 Event Terbaru</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
    @foreach($events as $event)
        <div class="bg-gray-900/90 backdrop-blur-md rounded-2xl shadow-lg hover:shadow-cyan-500/30 transform hover:-translate-y-2 transition-all duration-300">
            <img src="{{ asset('storage/' . $event->cover_image) }}" class="w-full h-52 object-cover rounded-t-2xl">
            <div class="p-6">
                <h3 class="font-semibold text-xl text-white mb-2">{{ $event->title }}</h3>
                <p class="text-gray-400 text-sm mb-4">{{ $event->location }} • {{ $event->date }}</p>
                <a href="{{ route('events.show', $event) }}" class="inline-block px-5 py-2 bg-gradient-to-r from-cyan-400 to-yellow-400 text-gray-900 font-semibold rounded-lg hover:scale-105 shadow-md transition">
                    Lihat Detail
                </a>
            </div>
        </div>
    @endforeach
</div>

<!-- Galeri -->
<h2 class="text-3xl font-bold mb-8 border-b-4 border-cyan-400 inline-block pb-2">📸 Galeri Foto</h2>
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 mb-16">
    @foreach($galleries as $gallery)
        <div class="relative overflow-hidden rounded-xl shadow-lg group">
            <img src="{{ asset('storage/' . $gallery->image) }}" 
                 alt="Gallery Image" 
                 class="w-full h-56 sm:h-64 object-cover transform group-hover:scale-110 transition duration-500">
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent text-white text-center py-2 text-sm opacity-0 group-hover:opacity-100 transition">
                {{ $gallery->title }}
            </div>
        </div>
    @endforeach
</div>

<!-- Merchandise -->
<h2 class="text-3xl font-bold mb-8 border-b-4 border-cyan-400 inline-block pb-2">🛍 Merchandise Populer</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
    @foreach($merchandises as $merch)
        <div class="bg-gray-900/90 backdrop-blur-md rounded-2xl shadow-lg hover:shadow-yellow-400/30 transform hover:-translate-y-2 transition-all duration-300">
            <img src="{{ asset('storage/' . $merch->image) }}" class="w-full h-52 object-cover rounded-t-2xl">
            <div class="p-6">
                <h3 class="font-semibold text-xl text-white mb-2">{{ $merch->name }}</h3>
                <p class="text-gray-300 font-medium mb-4">Rp {{ number_format($merch->price, 0, ',', '.') }}</p>
                <a href="#" class="inline-block px-5 py-2 bg-gradient-to-r from-yellow-400 to-cyan-400 text-gray-900 rounded-lg hover:scale-105 shadow-md transition">
                    Beli Sekarang
                </a>
            </div>
        </div>
    @endforeach
</div>
@endsection
