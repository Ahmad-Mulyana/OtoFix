<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $antri = 0;
        $dikerjakan = 0;
        $selesai = 0;
        $pendapatan = 0;
        $recentOrders = collect();

        if (Schema::hasTable('service_orders')) {
            $antri = DB::table('service_orders')->where('status', 'antri')->count();
            $dikerjakan = DB::table('service_orders')->where('status', 'dikerjakan')->count();
            $selesai = DB::table('service_orders')->where('status', 'selesai')->count();
            $pendapatan = DB::table('service_orders')
                ->whereIn('status', ['selesai', 'diambil'])
                ->sum('total_cost');

            if (class_exists(\App\Models\ServiceOrder::class)) {
                $recentOrders = \App\Models\ServiceOrder::with(['customer', 'mechanic'])
                    ->latest()
                    ->take(5)
                    ->get();
            }
        }

        return view('dashboard', compact('antri', 'dikerjakan', 'selesai', 'pendapatan', 'recentOrders'));
    }
}