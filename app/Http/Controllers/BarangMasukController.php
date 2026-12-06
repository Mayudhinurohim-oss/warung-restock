<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Product;
use App\Models\Activity;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangMasuk = BarangMasuk::with('product')
            ->latest()
            ->get();

        return view('barang-masuk.index', compact('barangMasuk'));
    }

    public function create()
    {
        $products = Product::all();

        return view('barang-masuk.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable'
        ]);

        BarangMasuk::create([
            'product_id' => $request->product_id,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
        ]);

        $product = Product::findOrFail($request->product_id);

        $product->increment('stock', $request->jumlah);

        Activity::create([
            'user_id' => auth()->id(),
            'activity' => 'in',
            'module' => 'Barang Masuk',
            'description' => 'Memasukkan ' . $request->jumlah . ' ' . $product->unit . ' produk "' . $product->name . '"',
        ]);

        return redirect()
            ->route('barang-masuk.index')
            ->with('success', 'Barang masuk berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);

        $product = Product::findOrFail($barangMasuk->product_id);

        $product->decrement('stock', $barangMasuk->jumlah);

        Activity::create([
            'user_id' => auth()->id(),
            'activity' => 'delete',
            'module' => 'Barang Masuk',
            'description' => 'Menghapus transaksi barang masuk produk "' . $product->name . '"',
        ]);

        $barangMasuk->delete();

        return redirect()
            ->route('barang-masuk.index')
            ->with('success', 'Data barang masuk berhasil dihapus.');
    }
}