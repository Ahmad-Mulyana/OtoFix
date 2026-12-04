<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;

class DashboardController extends Controller
{
    public function index()
    {
        $antri      = ServiceOrder::where('status', 'antri')->count();
        $dikerjakan = ServiceOrder::where('status', 'dikerjakan')->count();
        $selesai    = ServiceOrder::where('status', 'selesai')->count();
        $pendapatan = ServiceOrder::whereIn('status', ['selesai', 'diambil'])->sum('total_cost');

        $recentOrders = ServiceOrder::with(['customer', 'mechanic', 'serviceType'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard', compact('antri', 'dikerjakan', 'selesai', 'pendapatan', 'recentOrders'));
    }
}
