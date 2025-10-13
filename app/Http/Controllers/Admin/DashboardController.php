<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // hari ini
        $today = Carbon::today();

        // 30 hari ke depan
        $threshold = $today->copy()->addDays(30);

        // update status: kalau sudah lewat expired, ubah status jadi expired
        Product::where('expiration_date', '<', $today)
            ->where('status', 'active')
            ->update(['status' => 'expired']);

        // ambil barang yang akan expired dalam 30 hari ke depan
        $expiringProducts = Product::whereBetween('expiration_date', [$today, $threshold])
            ->where('status', 'active') // biar cuma yang masih aktif
            ->get();

        return view('admin.dashboard.index', compact('expiringProducts'));
    }
}
