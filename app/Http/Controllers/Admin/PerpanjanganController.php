<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PerpanjanganAset;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerpanjanganController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:perpanjangan.index'])->only(['index']);
        $this->middleware(['permission:perpanjangan.create'])->only(['create', 'store']);
        $this->middleware(['permission:perpanjangan.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:perpanjangan.delete'])->only(['destroy']);
    }

    // Menampilkan daftar pengajuan perpanjangan aset
    public function index()
    {
        $perpanjangan = PerpanjanganAset::with(['product', 'user'])
            ->latest()
            ->paginate(10);

        return view('admin.perpanjangan.index', ['perpanjangans' => $perpanjangan]);
    }

    // Form pengajuan baru
    public function create()
    {
        $today = now();
        $limit = now()->addDays(30);

        $products = Product::whereDate('expiration_date', '<=', $limit)
            ->whereDate('expiration_date', '>=', $today)
            ->get();

        return view('admin.perpanjangan.create', compact('products'));
    }

    // Simpan pengajuan baru
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'old_expiration_date' => 'required|date',
            'new_expiration_date' => 'required|date|after:old_expiration_date',
            'keterangan' => 'required|string',
            'dokumen_pendukung' => 'nullable|file|mimes:pdf,jpg,png,docx|max:2048',
        ]);

        $data = $request->only([
            'product_id',
            'old_expiration_date',
            'new_expiration_date',
            'keterangan',
        ]);

        // Upload dokumen jika ada
        if ($request->hasFile('dokumen_pendukung')) {
            $fileName = time().'_'.$request->file('dokumen_pendukung')->getClientOriginalName();
            $request->file('dokumen_pendukung')->move(public_path('uploads/perpanjangan'), $fileName);
            $data['dokumen_pendukung'] = $fileName;
        }

        // Tambahkan data otomatis
        $data['user_id'] = Auth::id();
        $data['tanggal_pengajuan'] = now();
        $data['kode_perpanjangan'] = 'PERP-'.time();

        // Simpan ke tabel perpanjangan_asets (riwayat)
        $perpanjangan = PerpanjanganAset::create($data);

        // Perbarui tanggal expired produk langsung
        $product = Product::findOrFail($request->product_id);
        $product->update([
            'expiration_date' => $request->new_expiration_date,
        ]);

        return redirect()->route('admin.perpanjangan.index')
            ->with('success', 'Perpanjangan berhasil! Tanggal expired aset telah diperbarui.');
    }

    // Form edit
    public function edit($id)
    {
        $perpanjangan = PerpanjanganAset::findOrFail($id);
        $products = Product::all();

        return view('admin.perpanjangan.edit', compact('perpanjangan', 'products'));
    }

    // Update pengajuan
    public function update(Request $request, $id)
    {
        $perpanjangan = PerpanjanganAset::findOrFail($id);

        $request->validate([
            'new_expiration_date' => 'required|date|after:old_expiration_date',
            'keterangan' => 'required|string',
        ]);

        $updateData = $request->only([
            'new_expiration_date',
            'keterangan',
        ]);

        // Jika upload file baru
        if ($request->hasFile('dokumen_pendukung')) {
            $fileName = time().'_'.$request->file('dokumen_pendukung')->getClientOriginalName();
            $request->file('dokumen_pendukung')->move(public_path('uploads/perpanjangan'), $fileName);
            $updateData['dokumen_pendukung'] = $fileName;
        }

        $perpanjangan->update($updateData);

        return redirect()->route('admin.perpanjangan.index')
            ->with('success', 'Data perpanjangan berhasil diperbarui.');
    }

    // Hapus pengajuan
    public function destroy($id)
    {
        $perpanjangan = PerpanjanganAset::findOrFail($id);
        // $image = Storage::disk('public')->delete('perpanjangan/'.basename($perpanjangan->image));
        $perpanjangan->delete();

        if ($perpanjangan) {
            return response()->json([
                'status' => 'success',
            ]);
        } else {
            return response()->json([
                'status' => 'error',
            ]);
        }
    }

    // public function destroy($id)
    // {
    //     $perpanjangan = PerpanjanganAset::findOrFail($id);
    //     $perpanjangan->delete();

    //     return redirect()->route('admin.perpanjangan.index')
    //         ->with('success', 'Data perpanjangan berhasil dihapus.');
    // }
}
