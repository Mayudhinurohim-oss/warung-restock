<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $barangMasuk = BarangMasuk::with('product')
            ->when($request->tanggal_awal, function ($query) use ($request) {
                $query->whereDate('tanggal', '>=', $request->tanggal_awal);
            })
            ->when($request->tanggal_akhir, function ($query) use ($request) {
                $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
            })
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
            ->when($request->tanggal_awal, function ($query) use ($request) {
                $query->whereDate('tanggal', '>=', $request->tanggal_awal);
            })
            ->when($request->tanggal_akhir, function ($query) use ($request) {
                $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
            })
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

        if ($request->jenis == 'masuk') {
            $laporan = $laporan->where('jenis', 'Barang Masuk')->values();
        }

        if ($request->jenis == 'keluar') {
            $laporan = $laporan->where('jenis', 'Barang Keluar')->values();
        }

        $totalBarangMasuk = $barangMasuk->count();
        $totalBarangKeluar = $barangKeluar->count();
        $totalTransaksi = $laporan->count();
        $totalJumlahBarang = $barangMasuk->sum('jumlah') + $barangKeluar->sum('jumlah');

        return view('laporan.index', compact(
            'laporan',
            'totalBarangMasuk',
            'totalBarangKeluar',
            'totalTransaksi',
            'totalJumlahBarang'
        ));
    }

    public function exportPdf(Request $request)
{
    $barangMasuk = BarangMasuk::with('product')
        ->when($request->tanggal_awal, function ($query) use ($request) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        })
        ->when($request->tanggal_akhir, function ($query) use ($request) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        })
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
        ->when($request->tanggal_awal, function ($query) use ($request) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        })
        ->when($request->tanggal_akhir, function ($query) use ($request) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        })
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

    if ($request->jenis == 'masuk') {
        $laporan = $laporan->where('jenis', 'Barang Masuk')->values();
    }

    if ($request->jenis == 'keluar') {
        $laporan = $laporan->where('jenis', 'Barang Keluar')->values();
    }

    $totalBarangMasuk = $barangMasuk->count();
    $totalBarangKeluar = $barangKeluar->count();
    $totalTransaksi = $laporan->count();
    $totalJumlahBarang = $barangMasuk->sum('jumlah') + $barangKeluar->sum('jumlah');
$pdf = Pdf::loadView('laporan.pdf', [
    'laporan'            => $laporan,
    'tanggalAwal'        => $request->tanggal_awal,
    'tanggalAkhir'       => $request->tanggal_akhir,
    'totalBarangMasuk'   => $totalBarangMasuk,
    'totalBarangKeluar'  => $totalBarangKeluar,
    'totalTransaksi'     => $totalTransaksi,
    'totalJumlahBarang'  => $totalJumlahBarang,
]);

$pdf->setPaper('A4', 'landscape');

Activity::create([
    'user_id' => auth()->id(),
    'activity' => 'download',
    'module' => 'Laporan',
    'description' => 'Mengunduh laporan transaksi dalam format PDF',
]);

return $pdf->download('Laporan-Restock-Warung.pdf');
}
}
