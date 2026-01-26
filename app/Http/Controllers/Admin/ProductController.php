<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsImport;
use Illuminate\Support\Facades\Log;
use App\Exports\ProductsTemplateExport;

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
        $products = Product::oldest()->when(request()->q, function ($products) {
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
            'price' => $request->input('price'),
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
                'price' => $request->input('price'),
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
                'price' => $request->input('price'),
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

    /**
     * Show import form for products
     */
    public function showImportForm()
    {
        return view('admin.product.import');
    }

    /**
     * Download Excel template for products
     */
    public function downloadTemplate()
    {
        return Excel::download(new ProductsTemplateExport(), 'products-template.xlsx');
    }

    /**
     * Handle import file upload (Excel)
     */
    public function importProcess(Request $request)
    {
        $this->validate($request, [
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        $file = $request->file('file');

        // store uploaded file temporarily to storage/app/imports
        $path = $file->store('imports');

        $import = new ProductsImport(auth()->id());

        try {
            Log::info('Starting products import', ['path' => $path, 'user_id' => auth()->id(), 'filename' => $file->getClientOriginalName()]);

            // Use the uploaded file directly to avoid storage/path issues
            // Maatwebsite Excel accepts UploadedFile or a file path. Pass the uploaded file object.
            Excel::import($import, $file);

            Log::info('Products import finished successfully', ['path' => $path, 'user_id' => auth()->id()]);
            return redirect()->route('admin.product.index')->with('success', 'Import berhasil!');

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            Log::warning('Products import validation failed', ['path' => $path, 'failures' => $e->failures()]);
            $failures = $e->failures();
            $failureDetails = array_map(function ($f) {
                return [
                    'row' => $f->row(),
                    'errors' => $f->errors(),
                    'values' => $f->values(),
                ];
            }, $failures);
            return redirect()->back()->with('error', 'Import gagal: ada baris yang tidak valid.')->with('import_failures', $failureDetails);

        } catch (\Exception $e) {
            Log::error('Products import error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'path' => $path,
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }
}
