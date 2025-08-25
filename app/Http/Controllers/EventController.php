<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // READ - List Event
    public function index()
    {
        $events = Event::latest()->get();
        return view('event.index', compact('events'));
    }

    // READ - Detail Event
    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('event.show', compact('event'));
    }

    // CREATE - Form tambah event
    public function create()
    {
        return view('event.create');
    }

    // CREATE - Simpan event baru
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'date'        => 'required|date',
            'location'    => 'required|string|max:255',
            'description' => 'required|string',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $coverImagePath = null;
        if ($request->hasFile('cover_image')) {
            $coverImagePath = $request->file('cover_image')->store('events', 'public');
        }

        Event::create([
            'title'       => $request->title,
            'date'        => $request->date,
            'location'    => $request->location,
            'description' => $request->description,
            'cover_image' => $coverImagePath,
        ]);

        return redirect()->route('events.index')->with('success', 'Event berhasil ditambahkan.');
    }

    // UPDATE - Form edit event
    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('event.edit', compact('event'));
    }

    // UPDATE - Simpan perubahan event
    public function update(Request $request, Event $event)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'date' => 'required|date',
        'location' => 'required|string|max:255',
        'description' => 'nullable|string',
        'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $data = $request->only(['title', 'date', 'location', 'description']);

    if ($request->hasFile('cover_image')) {
        // Hapus gambar lama jika ada
        if ($event->cover_image && \Storage::exists('public/' . $event->cover_image)) {
            \Storage::delete('public/' . $event->cover_image);
        }
        // Simpan gambar baru
        $data['cover_image'] = $request->file('cover_image')->store('events', 'public');
    }

    $event->update($data);

    return redirect()->route('events.index')->with('success', 'Event berhasil diperbarui.');
}

    // DELETE - Hapus event
    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        if ($event->cover_image) {
            \Storage::disk('public')->delete($event->cover_image);
        }
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event berhasil dihapus.');
    }
}
