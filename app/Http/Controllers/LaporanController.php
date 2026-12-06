<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->jenis;

        $barangMasuk = BarangMasuk::with('product')
            ->get()
            ->map(function ($item) {
                return [
                    'tanggal' => $item->tanggal,
                    'jenis' => 'Barang Masuk',
                    'produk' => $item->product->name,
                    'jumlah' => $item->jumlah,
                    'keterangan' => $item->keterangan,
                ];
            });

        $barangKeluar = BarangKeluar::with('product')
            ->get()
            ->map(function ($item) {
                return [
                    'tanggal' => $item->tanggal,
                    'jenis' => 'Barang Keluar',
                    'produk' => $item->product->name,
                    'jumlah' => $item->jumlah,
                    'keterangan' => $item->keterangan,
                ];
            });

        $laporan = $barangMasuk
            ->merge($barangKeluar)
            ->sortByDesc('tanggal')
            ->values();

        if ($jenis == 'masuk') {
            $laporan = $laporan->where('jenis', 'Barang Masuk')->values();
        }

        if ($jenis == 'keluar') {
            $laporan = $laporan->where('jenis', 'Barang Keluar')->values();
        }

        return view('laporan.index', compact('laporan'));
    }
}