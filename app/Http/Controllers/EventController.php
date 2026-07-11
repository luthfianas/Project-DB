<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;

class EventController extends Controller
{
    public function show(Event $event)
    {
        // Mengambil semua kategori untuk menu
        $categories = Category::all();

        // Menampilkan halaman detail event
        return view('event-detail', compact('categories', 'event'));
    }

    public function checkout($id)
    {
        return view('checkout', compact('id'));
    }
}