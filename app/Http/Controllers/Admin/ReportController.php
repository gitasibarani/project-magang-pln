<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Locations;
use App\Models\Product;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:reports.index'])->only(['index']);
    }

    public function index(Request $request)
    {
        // Query untuk data tabel dengan filter
        $query = Product::with(['category', 'location']);

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter lokasi
        // if ($request->filled('location_id')) {
        //     $query->whereHas('location', function ($query) use ($request) {
        //         $query->where('id', $request->location_id);
        //     });
        // }
        if ($request->filled('location_id')) {
             $query->whereHas('location', function ($q) use ($request) {
                 $q->where('id', $request->location_id) ->whereIn('id', function ($sub) {
                    $sub->selectRaw('MAX(id)')
                  ->from('locations')
                  ->groupBy('product_id');
          });
    });
}

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tanggal
        if ($request->filled('date_filter')) {
            $dateFilter = $request->date_filter;

            switch ($dateFilter) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'yesterday':
                    $query->whereDate('created_at', today()->subDay());
                    break;
                case 'this_week':
                    $query->whereBetween('created_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek(),
                    ]);
                    break;
                case 'this_month':
                    $query->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year);
                    break;
                case 'this_year':
                    $query->whereYear('created_at', now()->year);
                    break;
            }
        }

        // Filter rentang tanggal custom
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date.' 00:00:00',
                $request->end_date.' 23:59:59',
            ]);
        }

        // Ambil data dengan pagination dan pertahankan filter
        $products = $query->latest()->paginate(10)->appends($request->all());

        // Query terpisah untuk ringkasan yang mengikuti filter
        $summaryQuery = Product::query();

        // Terapkan filter yang sama untuk ringkasan
        if ($request->filled('category_id')) {
            $summaryQuery->where('category_id', $request->category_id);
        }

        if ($request->filled('location_id')) {
            $summaryQuery->whereHas('location', function ($query) use ($request) {
                $query->where('id', $request->location_id);
            });
        }

        if ($request->filled('status')) {
            $summaryQuery->where('status', $request->status);
        }

        // Terapkan filter tanggal pada summary
        if ($request->filled('date_filter')) {
            $dateFilter = $request->date_filter;

            switch ($dateFilter) {
                case 'today':
                    $summaryQuery->whereDate('created_at', today());
                    break;
                case 'yesterday':
                    $summaryQuery->whereDate('created_at', today()->subDay());
                    break;
                case 'this_week':
                    $summaryQuery->whereBetween('created_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek(),
                    ]);
                    break;
                case 'this_month':
                    $summaryQuery->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year);
                    break;
                case 'this_year':
                    $summaryQuery->whereYear('created_at', now()->year);
                    break;
            }
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $summaryQuery->whereBetween('created_at', [
                $request->start_date.' 00:00:00',
                $request->end_date.' 23:59:59',
            ]);
        }

        // Hitung ringkasan berdasarkan filter
        $total = $summaryQuery->count();
        $active = (clone $summaryQuery)->where('status', 'active')->count();
        $expired = (clone $summaryQuery)->where('status', 'expired')->count();

        // Data dropdown
        $categories = Category::orderBy('name')->get();
        $locations = Locations::orderBy('locationName')->get();

        return view('admin.report.index', compact(
            'products',
            'total',
            'active',
            'expired',
            'categories',
            'locations'
        ));
    }

    public function print(Request $request)
    {
        $query = Product::with(['category', 'location']);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('location_id')) {
            $query->whereHas('location', function ($query) use ($request) {
                $query->where('id', $request->location_id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Support the same quick date filters as index()
        if ($request->filled('date_filter')) {
            $dateFilter = $request->date_filter;

            switch ($dateFilter) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'yesterday':
                    $query->whereDate('created_at', today()->subDay());
                    break;
                case 'this_week':
                    $query->whereBetween('created_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek(),
                    ]);
                    break;
                case 'this_month':
                    $query->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year);
                    break;
                case 'this_year':
                    $query->whereYear('created_at', now()->year);
                    break;
            }
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date.' 00:00:00',
                $request->end_date.' 23:59:59',
            ]);
        }

        $reports = $query->get();

        $total = $reports->count();
        $active = $reports->where('status', 'active')->count();
        $expired = $reports->where('status', 'expired')->count();

        $categories = Category::orderBy('name')->get();
        $locations = Locations::orderBy('locationName')->get();

        return view('admin.report.print', compact('reports', 'total', 'active', 'expired', 'categories', 'locations'));
    }

    // CSV export removed per user request
}
