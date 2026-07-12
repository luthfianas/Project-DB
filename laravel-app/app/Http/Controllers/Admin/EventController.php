<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('category')->latest()->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'date'        => 'required|date',
            'location'    => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|numeric|min:1',
            'poster'      => 'nullable|image|max:2048',
        ]);

        // Upload Poster
        if ($request->hasFile('poster')) {

            $file = $request->file('poster');

            $fileName = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('posters'), $fileName);

            $data['poster_path'] = 'posters/'.$fileName;
        }

        Event::create($data);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Data Event berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        $categories = Category::all();

        return view('admin.events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'date'        => 'required|date',
            'location'    => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|numeric|min:1',
            'poster'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('poster')) {

            // Hapus gambar lama
            if ($event->poster_path && file_exists(public_path($event->poster_path))) {
                unlink(public_path($event->poster_path));
            }

            $file = $request->file('poster');

            $fileName = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('posters'), $fileName);

            $data['poster_path'] = 'posters/'.$fileName;
        }

        $event->update($data);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        if ($event->poster_path && file_exists(public_path($event->poster_path))) {
            unlink(public_path($event->poster_path));
        }

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Data Event berhasil dihapus.');
    }
}