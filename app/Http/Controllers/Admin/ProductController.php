<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function print(Product $product)
    {

        return view('admin.product.print', compact('product'));
    }

    // public function printQr($id)
    // {
    //     $product = Product::findOrFail($id);
    //     return view('admin.product.print', compact('product'));

    // }

    public function __construct()
    {
        $this->middleware(['permission:products.index'])->only(['index']);
        $this->middleware(['permission:products.create'])->only(['create', 'store']);
        $this->middleware(['permission:products.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:products.delete'])->only(['destroy']);
        $this->middleware(['permission:products.print'])->only(['print']);
    }

    public function index()
    {
        $products = Product::latest()->when(request()->q, function ($products) {
            $products = $products->where('name', 'like', '%'.request()->q.'%');

        })->paginate(10);

        return view('admin.product.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'category_id' => 'required',
            'image' => 'required|mimes:png,jpg,jpeg|max:4600',
            'expiration_date' => ['required', 'date', 'after:today'],
            'status' => 'required',
        ], [
            'expiration_date.after' => 'Tanggal harus lebih dari hari ini.',
        ]);
        $image = $request->file('image');
        $image->storeAs('products', $image->hashName(), 'public');
        $today = Carbon::today();
        $year = $today->year;
        $month = $today->month;
        $randomNumber = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        $product_code = 'BRG-'.$year.$month.$randomNumber;
        $products = Product::create([
            'product_code' => $product_code,
            'name' => $request->input('name'),
            'category_id' => $request->input('category_id'),
            // 'barcode' => $barcode_value,
            'barcode' => strtoupper($product_code),
            'image' => $image->hashName(),
            'user_id' => auth()->user()->id,
            'date_product_add' => $today,
            'expiration_date' => $request->input('expiration_date'),
            'status' => $request->input('status'),
        ]);
        if ($products) {
            // redirect dengan pesan sukses
            return redirect()->route('admin.product.index')->with(['success' => 'Data Berhasil Disimpan!']);
        } else {
            // redirect dengan pesan error
            return redirect()->route('admin.product.index')->with(['error' => 'Data Gagal Disimpan!']);
        }
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('admin.product.edit', compact('categories', 'product'));
    }

    public function update(Request $request, Product $product)
    {
        $this->validate($request, [
            'name' => 'required',
            'category_id' => 'required',
            'expiration_date' => ['required', 'date', 'after:today'],
            'status' => 'required',
        ], [
            'expiration_date.after' => 'Tanggal harus lebih dari hari ini.',
        ]);

        $product = Product::findOrFail($product->id);
        if ($request->file('image') == '') {
            $product->update([
                'product_code' => $request->input('product_code'),
                'name' => $request->input('name'),
                'category_id' => $request->input('category_id'),
                'user_id' => auth()->user()->id,
                'expiration_date' => $request->input('expiration_date'),
                'status' => $request->input('status'),
            ]);
        } else {
            $this->validate($request, [
                'image' => 'required|mimes:png,jpg,jpeg|max:4600',
            ]);
            $image = $request->file('image');
            Storage::disk('public')->delete('products/'.basename($product->image));
            $image->storeAs('products', $image->hashName(), 'public');
            $product->update([
                'image' => $image->hashName(),
                'product_code' => $request->input('product_code'),
                'name' => $request->input('name'),
                'category_id' => $request->input('category_id'),
                'user_id' => auth()->user()->id,
                'expiration_date' => $request->input('expiration_date'),
                'status' => $request->input('status'),
            ]);
        }
        if ($product) {
            // redirect dengan pesan sukses
            return redirect()->route('admin.product.index')->with(['success' => 'Data Berhasil Diupdate!']);
        } else {
            // redirect dengan pesan error
            return redirect()->route('admin.product.index')->with(['error' => 'Data Gagal Diupdate!']);
        }
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $image = Storage::disk('public')->delete('products/'.basename($product->image));
        $product->delete();

        if ($product) {
            return response()->json([
                'status' => 'success',
            ]);
        } else {
            return response()->json([
                'status' => 'error',
            ]);
        }
    }

    public function show($id)
    {
        $product = Product::with(['repairs', 'category', 'user'])->findOrFail($id);

        return view('admin.product.show', compact('product'));
    }

    public function qrshow($id)
    {
        $product = Product::with(['repairs', 'category', 'user'])->findOrFail($id);

        return view('admin.product.qrshow', compact('product'));
    }
}
