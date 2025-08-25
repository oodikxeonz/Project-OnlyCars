<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Menampilkan semua data galeri.
     */
    public function index()
    {
        $galleries = Gallery::all();
        return view('gallery.index', compact('galleries'));
    }

    /**
     * Menampilkan form tambah galeri.
     */
    public function create()
    {
        return view('gallery.create');
    }

    /**
     * Menyimpan data galeri baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Simpan file gambar
        $imagePath = $request->file('image')->store('gallery', 'public');

        // Simpan ke database
        Gallery::create([
            'title' => $request->title,
            'image' => $imagePath,
        ]);

        return redirect()->route('gallery.index')->with('success', 'Galeri berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit galeri.
     */
    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);
        return view('gallery.edit', compact('gallery'));
    }

    public function show($id)
{
    $gallery = Gallery::findOrFail($id);
    return view('gallery.show', compact('gallery'));
}

public function update(Request $request, $id)
{
    $gallery = Gallery::findOrFail($id);

    $request->validate([
        'title' => 'required|max:255',
        'description' => 'nullable|string|max:500',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $gallery->title = $request->title;
    $gallery->description = $request->description;

    if ($request->hasFile('image')) {
       
        if ($gallery->image && \Storage::exists('public/' . $gallery->image)) {
            \Storage::delete('public/' . $gallery->image);
        }

        $imagePath = $request->file('image')->store('gallery', 'public');
        $gallery->image = $imagePath;
    }

    $gallery->save();

    return redirect()->route('gallery.index')
        ->with('success', 'Galeri berhasil diperbarui!');
}


    /**
     * Menghapus galeri.
     */
    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);
        $gallery->delete();

        return redirect()->route('gallery.index')->with('success', 'Galeri berhasil dihapus!');
    }
}
// app/Http/Controllers/GalleryController.php


