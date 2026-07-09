<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Tambahkan ini untuk keperluan hitung SUM di DB

class BarangController extends Controller
{
    public function index() {
        return Barang::all();
    }

    // FUNGSI BARU: Untuk menghitung ringkasan data di Dashboard
    public function dashboardSummary() {
        // 1. Total Jenis Barang (hitung jumlah baris data)
        $totalJenis = Barang::count();

        // 2. Total Stok Keseluruhan (penjumlahan kolom stok)
        $totalStok = Barang::sum('stok');

        // 3. Total Nilai Aset / Modal (penjumlahan dari harga_beli * stok)
        $totalAset = DB::table('barangs')
            ->selectRaw('SUM(harga_beli * stok) as total_aset')
            ->first()
            ->total_aset ?? 0;

        return response()->json([
            'total_jenis' => $totalJenis,
            'total_stok' => (int)$totalStok,
            'total_aset' => (float)$totalAset,
        ], 200);
    }

    public function store(Request $request) {
        $barang = Barang::create($request->all());
        return response()->json($barang, 201);
    }

    public function show($id) {
        return Barang::findOrFail($id);
    }

    public function update(Request $request, $id) {
        $barang = Barang::findOrFail($id);
        $barang->update($request->all());
        return response()->json($barang, 200);
    }

    public function destroy($id) {
        $barang = Barang::findOrFail($id);
        $barang->delete();
        return response()->json(null, 204);
    }
}