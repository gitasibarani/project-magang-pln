<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        // digunakan untuk mengambil hari ini
        $today = Carbon::today();

        // digunakan untuk mengambil 30 hari ke depan
        $threshold = $today->copy()->addDays(30);

        // barang yang expired dalam 30 hari ke depan
        $expiringProducts = Product::whereBetween('expiration_date', [$today, $threshold])->get();

        return view('admin.dashboard.index', compact('expiringProducts'));
    }
}
