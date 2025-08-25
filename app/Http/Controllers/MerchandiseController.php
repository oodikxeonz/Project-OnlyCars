<?php

namespace App\Http\Controllers;

use App\Models\Merchandise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MerchandiseController extends Controller
{
    // List semua produk
    public function index()
    {
        $merchandises = Merchandise::all();
        return view('merchandise.index', compact('merchandises'));
    }

    // Form tambah produk
    public function create()
    {
        return view('merchandise.create');
    }

    // Simpan produk baru
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('name', 'price', 'description');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('merchandise', 'public');
        }

        Merchandise::create($data);

        return redirect()->route('merchandise.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    // Form edit produk
    public function edit($id)
    {
        $merchandise = Merchandise::findOrFail($id);
        return view('merchandise.edit', compact('merchandise'));
    }

    // Detail produk
    public function show($id)
    {
        $merchandise = Merchandise::findOrFail($id);
        return view('merchandise.show', compact('merchandise'));
    }

    // Update produk
    public function update(Request $request, $id)
    {
        $merchandise = Merchandise::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($merchandise->image_merch) {
                Storage::disk('public')->delete($merchandise->image_merch);
            }
            $imagePath = $request->file('image')->store('merchandise', 'public');
            $merchandise->image_merch = $imagePath;
        }

        $merchandise->name = $request->name;
        $merchandise->price = $request->price;
        $merchandise->description = $request->description;
        $merchandise->save();

        return redirect()->route('merchandises.index')->with('success', 'Produk berhasil diperbarui.');
    }

    // Hapus produk
    public function destroy($id)
    {
        $merchandise = Merchandise::findOrFail($id);

        // Hapus gambar jika ada
        if ($merchandise->image_merch) {
            Storage::disk('public')->delete($merchandise->image_merch);
        }

        $merchandise->delete();

        return redirect()->route('merchandises.index')->with('success', 'Produk berhasil dihapus.');
    }
}
