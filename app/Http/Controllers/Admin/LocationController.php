<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Locations;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LocationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:locations.index'])->only(['index']);
        $this->middleware(['permission:locations.create'])->only(['create', 'store']);
        $this->middleware(['permission:locations.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:locations.delete'])->only(['destroy']);
    }

    public function index()
    {
        $locations = Locations::latest()->when(request()->q, function ($locations) {
            $locations = $locations->where('name', 'like', '%' . request()->q . '%');
        })->paginate(10);
        return view('admin.location.index', compact('locations'));
    }

    public function create()
    {
        $products = Product::all();
        $employees = Employee::all();
        return view('admin.location.create', compact('products', 'employees'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'product_id' => 'required',
            'locationName' => 'required',
            'employee_id' => 'required',
            'distributionDate' => 'required',
            'handoverDocument' => 'required|file|mimes:pdf|max:2048',
        ], [
            'handoverDocument.required' => 'File PDF wajib diunggah.',
            'handoverDocument.mimes' => 'File harus berformat PDF.',
            'handoverDocument.max' => 'Ukuran file maksimal 2MB.',
        ]);

        $fileName = $request->file('handoverDocument');
        $request->file('handoverDocument')->storeAs('locations', $fileName->hashName(), 'public');

        $location = Locations::create([
            'product_id' => $request->input('product_id'),
            'locationName' => $request->input('locationName'),
            'employee_id' => $request->input('employee_id'),
            'distributionDate' => $request->input('distributionDate'),
            'handoverDocument' => $fileName->hashName(),
        ]);

        if ($location) {
            //redirect dengan pesan sukses
            return redirect()->route('admin.location.index')->with(['success' => 'Data Berhasil Disimpan!']);
        } else {
            //redirect dengan pesan error
            return redirect()->route('admin.location.index')->with(['error' => 'Data Gagal Disimpan!']);
        }
    }

    public function edit(Locations $location)
    {
        $products = Product::all();
        $employees = Employee::all();
        return view('admin.location.edit', compact('location', 'products', 'employees'));
    }

    public function update(Request $request, Locations $location)
    {
        $this->validate($request, [
            'product_id' => 'required',
            'locationName' => 'required',
            'employee_id' => 'required',
            'distributionDate' => 'required',
        ]);

        $location = Locations::findOrFail($location->id);

        if ($request->file('handoverDocument') == "") {
            $location->update([
                'product_id' => $request->input('product_id'),
                'locationName' => $request->input('locationName'),
                'employee_id' => $request->input('employee_id'),
                'distributionDate' => $request->input('distributionDate'),
            ]);
        } else {
            $this->validate($request, [
                'handoverDocument' => 'required|file|mimes:pdf|max:2048',
            ], [
                'handoverDocument.required' => 'File PDF wajib diunggah.',
                'handoverDocument.mimes' => 'File harus berformat PDF.',
                'handoverDocument.max' => 'Ukuran file maksimal 2MB.',

            ]);
            $fileName = $request->file('handoverDocument');
            Storage::disk('public')->delete('locations/' . basename($location->handoverDocument));
            $request->file('handoverDocument')->storeAs('locations', $fileName->hashName(), 'public');
            $location->update([
                'product_id' => $request->input('product_id'),
                'locationName' => $request->input('locationName'),
                'employee_id' => $request->input('employee_id'),
                'distributionDate' => $request->input('distributionDate'),
                'handoverDocument' => $fileName->hashName(),
            ]);
        }

        if ($location) {
            //redirect dengan pesan sukses
            return redirect()->route('admin.location.index')->with(['success' => 'Data Berhasil Diupdate!']);
        } else {
            //redirect dengan pesan error
            return redirect()->route('admin.location.index')->with(['error' => 'Data Gagal Diupdate!']);
        }
    }
    public function destroy($id)
    {
        $location = Locations::findOrFail($id);
        $image = Storage::disk('public')->delete('locations/' . basename($location->image));
        $location->delete();

        if ($location) {
            return response()->json([
                'status' => 'success'
            ]);
        } else {
            return response()->json([
                'status' => 'error'
            ]);
        }
    }
}