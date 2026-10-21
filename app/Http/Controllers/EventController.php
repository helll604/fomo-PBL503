<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function home()
    {
        $events = Event::with('categories')
            ->where('status', 'published')
            ->orderBy('start_at', 'asc')
            ->limit(3)
            ->get();

        return view('pages.landing', compact('events')); 
    }

    public function show(string $slug)
    {
        $event = Event::with('categories')
            ->where('share_slug', $slug)
            ->firstOrFail();

        return view('pages.detail', compact('event', 'slug'));
    }

    public function index(Request $request)
    {
        $query = Event::with('categories');

        // Filter keyword
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        // Filter lokasi
        if ($request->filled('lokasi')) {
            $query->where('location_detail', 'like', '%' . $request->lokasi . '%');
        }

        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('start_at', $request->tanggal);
        }

        // Filter TIKET 
      if ($request->filled('tiket')) {
    $query->where('ticket_type', $request->tiket);
}

        // Filter KATEGORI
      if ($request->filled('kategori')) {
    $query->whereHas('categories', function ($q) use ($request) {
        $q->where('slug', $request->kategori);
    });
}

        // Hasil filter
        $events = $query->orderBy('start_at', 'asc')->get();

        // Data kategori untuk chip
        $categories = Category::orderBy('id')->get();

        // Rekomendasi event untuk section bawah
        $rekomendasi = Event::with('categories')
            ->where('status', 'published')
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('pages.jelajah', compact('events', 'categories', 'rekomendasi'));
    }
}