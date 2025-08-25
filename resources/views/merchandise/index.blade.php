@extends('layouts.app')

@section('title', 'Daftar Merchandise - OnlyCars')

@section('content')
<div class="max-w-7xl mx-auto p-6 bg-gray-900/90 backdrop-blur-md shadow-xl rounded-2xl border border-gray-800">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-yellow-400 bg-clip-text text-transparent">
            Daftar Merchandise
        </h1>
        <a href="{{ route('merchandise.create') }}" 
           class="bg-gradient-to-r from-cyan-400 to-yellow-400 hover:scale-105 text-gray-900 px-5 py-2 rounded-xl font-semibold shadow-md transition">
            + Tambah Merchandise
        </a>
    </div>

    @if($merchandises->count() > 0)
        <div class="overflow-x-auto rounded-xl shadow-inner border border-gray-800">
            <table class="min-w-full rounded-xl overflow-hidden">
                <thead class="bg-gradient-to-r from-cyan-500 to-yellow-500 text-gray-900 font-bold uppercase text-sm">
                    <tr class="text-left">
                        <th class="p-3">No</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Deskripsi</th>
                        <th class="p-3">Harga</th>
                        <th class="p-3">Foto</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @foreach ($merchandises as $index => $item)
                        <tr class="hover:bg-gray-800/80 hover:shadow-md hover:shadow-cyan-400/20 transition">
                            <td class="p-3">{{ $index + 1 }}</td>
                            <td class="p-3 font-semibold text-white">{{ $item->name }}</td>
                            <td class="p-3 text-gray-400">{{ Str::limit($item->description, 50) }}</td>
                            <td class="p-3 text-yellow-400 font-bold">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td class="p-3">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" 
                                         alt="{{ $item->name }}" 
                                         class="w-20 h-20 object-cover rounded-lg border border-gray-700 shadow-sm">
                                @else
                                    <span class="text-gray-500 text-sm">Tidak ada foto</span>
                                @endif
                            </td>
                            <td class="p-3 flex space-x-2">
                                <a href="{{ route('merchandise.show', $item->id) }}" 
                                   class="px-3 py-1 bg-cyan-500 hover:bg-cyan-600 text-white rounded-lg text-sm shadow transition">
                                   Detail
                                </a>
                                <a href="{{ route('merchandise.edit', $item->id) }}" 
                                   class="px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-black rounded-lg text-sm shadow transition">
                                   Edit
                                </a>
                                <form action="{{ route('merchandise.destroy', $item->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus merchandise ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm shadow transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-center text-gray-500 mt-6">Belum ada merchandise</p>
    @endif
</div>
@endsection
