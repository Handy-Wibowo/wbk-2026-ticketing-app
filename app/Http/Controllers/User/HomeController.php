<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Kategori;
use App\Models\Order;
use App\Models\Tiket;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Kategori::all();

        $eventsQuery = Event::with(['kategori', 'tikets'])
            ->withMin('tikets', 'harga');

        // Category filter
        if ($request->filled('kategori')) {
            $eventsQuery->where('kategori_id', $request->kategori);
        }

        // Search by title or location
        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $eventsQuery->where(function ($query) use ($search) {
                $query->where('judul', 'like', '%'.$search.'%')
                    ->orWhere('lokasi', 'like', '%'.$search.'%');
            });
        }

        // Sort: default is nearest date
        match ($request->input('sort')) {
            'termurah' => $eventsQuery->orderByRaw('tikets_min_harga IS NULL')->orderBy('tikets_min_harga'),
            default => $eventsQuery->orderBy('tanggal_waktu'),
        };

        $events = $eventsQuery->get();

        // Nearest event that still has remaining ticket stock becomes the hero spotlight
        $featured = Event::with(['kategori', 'tikets'])
            ->withMin('tikets', 'harga')
            ->whereHas('tikets', fn ($query) => $query->where('stok', '>', 0))
            ->orderBy('tanggal_waktu')
            ->first();

        $stats = [
            'events' => Event::count(),
            'categories' => Kategori::count(),
            'tickets' => (int) Tiket::sum('stok'),
            'orders' => Order::count(),
        ];

        return view('home', compact('events', 'categories', 'featured', 'stats'));
    }
}
