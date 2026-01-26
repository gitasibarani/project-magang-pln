<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Models\Product;
use App\Models\AppNotification;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        Cache::forget('dashboard.expiring_products');

        // hari ini
        $today = Carbon::today();

        // 30 hari ke depan
        $threshold = $today->copy()->addDays(30);

        // Ambil barang yang akan expired dalam 30 hari ke depan
        $expiringProducts = cache()->remember('dashboard.expiring_products', 300, function () use ($today, $threshold) {
            return Product::whereBetween('expiration_date', [$today, $threshold])
                ->where('status', 'active')
                ->with('category')
                ->get();
        });

        // Hitung jumlah per kategori untuk seluruh produk (bukan hanya yang expiring)
        $byCategory = Product::selectRaw("COALESCE(categories.name, 'Uncategorized') as category_name, count(products.id) as cnt")
            ->leftJoin('categories', 'products.category_id', 'categories.id')
            ->groupBy('category_name')
            ->orderByDesc('cnt')
            ->pluck('cnt', 'category_name');

        $labels = $byCategory->keys()->toArray();
        $counts = array_values($byCategory->toArray());

        return view('admin.dashboard.index', compact('expiringProducts', 'labels', 'counts'));
    }
}
