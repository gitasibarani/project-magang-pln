<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Repair;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Employee;
use App\Models\Alert;
use Illuminate\Support\Facades\Storage;


class RepairController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:repairs.index'])->only(['index']);
        $this->middleware(['permission:repairs.create'])->only(['create', 'store']);
        $this->middleware(['permission:repairs.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:repairs.delete'])->only(['destroy']);
    }

    public function index()
    {
        $repairs = Repair::latest()->when(request()->q, function ($repairs) {
        $repairs = $repairs->where('name', 'like', '%' . request()->q . '%');
        })->paginate(10);
        return view('admin.repair.index', compact('repairs'));
    }

    public function create()
    {
        $products = Product::all();
        $employees = Employee::all();
        return view('admin.repair.create', compact('products', 'employees'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'product_id' => 'required',
           // 'condition' => 'required',
            'repaired_date' => 'required',
            'repaired_by' => 'required',
            'description' => 'required',
            'document' => 'required|file|mimes:pdf|max:4048',
        ],
        [
            'document.required' => 'File PDF wajib diunggah.',
            'document.mimes' => 'File harus berformat PDF.',
            'document.max' => 'Ukuran file maksimal 4MB.'
        ]);

        $fileName = $request->file('document');
        $request->file('document')->storeAs('repairs', $fileName->hashName(), 'public');

        $repair = Repair::create([
            'product_id' => $request->input('product_id'),
           // 'condition' => $request->input('condition'),
            'repaired_date' => $request->input('repaired_date'),
            'repaired_by' => $request->input('repaired_by'),
            'description' => $request->input('description'),
            'document' => $fileName->hashName(),
        ]);

        if ($request->condition === 'rusak_ringan') {

             $total = Repair::where('product_id', $request->product_id)
             ->count();

             if ($total == 5) {
                 Alert::create([
                     'product_id' => $request->product_id,
                     'alert_type' => 'PERHATIAN KHUSUS',
                     'message' => 'Produk dengan ID ' . $request->input('product_id') . ' membutuhkan perhatian karena mengalami gangguan 5 kali.',
                     'status' => 'active',
                 ]);
             }
        }

        if ($repair) {
            return redirect()->route('admin.repair.index')->with(['success' => 'Data Berhasil Disimpan!']);
        } else {

            return redirect()->route('admin.repair.index')->with(['error' => 'Data Gagal Disimpan!']);
        }
    }

    public function edit(Repair $repair)
    {
        $products = Product::all();
        $employees = Employee::all();
        return view('admin.repair.edit', compact('repair', 'products', 'employees'));
    }

    public function update(Request $request, Repair $repair)
    {
        $this->validate($request, [
            'product_id' => 'required',
            'repaired_date' => 'required',
            'repaired_by' => 'required',
            'description' => 'required',
            //'document' => 'document',
        ]);

        $repair = Repair::findOrFail($repair->id);
        if ($request->hasFile('document')) {
            $this->validate($request, [
                'document' => 'required|file|mimes:pdf|max:3600',
            ], [
                'document.required' => 'File PDF wajib diunggah.',
                'document.mimes' => 'File harus berformat PDF.',
                'document.max' => 'Ukuran file maksimal 2MB.'
            ]);

            Storage::disk('public')->delete('repairs/' . basename($repair->document));

            $fileName = $request->file('document');
            $fileName->storeAs('repairs', $fileName->hashName(), 'public');

            $repair->update([
                'product_id' => $request->input('product_id'),
                'repaired_date' => $request->input('repaired_date'),
                'repaired_by' => $request->input('repaired_by'),
                'description' => $request->input('description'),
                'document' => $fileName->hashName(),
            ]);
        } else {
            $repair->update([
                'product_id' => $request->input('product_id'),
                'repaired_date' => $request->input('repaired_date'),
                'repaired_by' => $request->input('repaired_by'),
                'description' => $request->input('description'),
            ]);
        }

        if ($repair) {
            //redirect dengan pesan sukses
            return redirect()->route('admin.repair.index')->with(['success' => 'Data Berhasil Diupdate!']);
        } else {
            //redirect dengan pesan error
            return redirect()->route('admin.repair.index')->with(['error' => 'Data Gagal Diupdate!']);
        }
    }
     public function destroy($id)
    {
        $repair = Repair::findOrFail($id);
        if ($repair->document && Storage::disk('public')->exists('repairs/' . basename($repair->document))){
            Storage::disk('public')->delete('repairs/'. basename($repair->document));
        }

        $delete = $repair->delete();
        return response()->json([
            'status' => $delete ? 'success' : 'error'
        ]);

        // if ($repair) {
        //     return response()->json([
        //         'status' => 'success'
        //     ]);
        // } else {
        //     return response()->json([
        //         'status' => 'error'
        //     ]);
        // }
    }

}
