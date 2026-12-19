<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use App\Models\Tiket;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $totalEvents = Event::count();
        $totalCategories = \App\Models\Kategori::count();
        $totalOrders = Order::count();
        $totalTickets = (int) Tiket::sum('stok');
        $recentOrders = Order::with(['user', 'event', 'tipePembayaran'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalEvents', 'totalCategories', 'totalOrders', 'totalTickets', 'recentOrders'));
    }
}
