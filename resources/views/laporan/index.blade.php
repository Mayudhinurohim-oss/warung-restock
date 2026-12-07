```blade
@extends('layouts.admin')

@section('content')

<!-- =======================================================
    REPORT HEADER
======================================================= -->

<div class="product-header">

    <div class="product-header-left">

        <div class="product-icon">
            <i class="bi bi-file-earmark-text"></i>
        </div>

        <div>

            <h1 class="product-title">
                Laporan
            </h1>

            <p class="product-subtitle">
                Lihat laporan transaksi barang masuk dan barang keluar.
            </p>

        </div>

    </div>

</div>

<!-- =======================================================
    TOOLBAR
======================================================= -->

<div class="toolbar">

    <form action="{{ route('laporan.index') }}" method="GET">

        <div class="toolbar-box align-items-end">

            <div class="toolbar-field">
                <label>Tanggal Awal</label>

                <input
                    type="date"
                    name="tanggal_awal"
                    class="form-control"
                    value="{{ request('tanggal_awal') }}">
            </div>

            <div class="toolbar-field">
                <label>Tanggal Akhir</label>

                <input
                    type="date"
                    name="tanggal_akhir"
                    class="form-control"
                    value="{{ request('tanggal_akhir') }}">
            </div>

           <button type="submit" class="btn-toolbar-search">
    <i class="bi bi-search"></i>
    Tampilkan
</button>

<a href="{{ route('laporan.index') }}"
   class="btn-toolbar-reset">
    Reset
</a>
<a href="{{ route('laporan.pdf', request()->query()) }}"
   class="btn-toolbar-pdf">
    <i class="bi bi-file-earmark-pdf"></i>
    Export PDF
</a>
        </div>

    </form>

</div>


<!-- =======================================================
    STAT CARD
======================================================= -->

<div class="row g-4 mb-4">

    <div class="col-xl-3 col-md-6">

        <div class="stat-card">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <div class="stat-title">
                        Barang Masuk
                    </div>

                    <div class="stat-value">
                        {{ $totalBarangMasuk }}
                    </div>

                    <div class="stat-desc">
                        Total transaksi masuk
                    </div>

                </div>

                <div class="stat-icon icon-green">

                    <i class="bi bi-box-arrow-in-down"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="stat-card">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <div class="stat-title">
                        Barang Keluar
                    </div>

                    <div class="stat-value">
                        {{ $totalBarangKeluar }}
                    </div>

                    <div class="stat-desc">
                        Total transaksi keluar
                    </div>

                </div>

                <div class="stat-icon icon-red">

                    <i class="bi bi-box-arrow-up"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="stat-card">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <div class="stat-title">
                        Total Transaksi
                    </div>

                    <div class="stat-value">
                        {{ $totalTransaksi }}
                    </div>

                    <div class="stat-desc">
                        Barang masuk & barang keluar
                    </div>

                </div>

                <div class="stat-icon icon-blue">

                    <i class="bi bi-arrow-left-right"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="stat-card">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <div class="stat-title">
                        Total Item
                    </div>

                    <div class="stat-value">
                        {{ $totalJumlahBarang }}
                    </div>

                    <div class="stat-desc">
                        Total barang diproses
                    </div>

                </div>

                <div class="stat-icon icon-purple">

                    <i class="bi bi-box-seam"></i>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- =======================================================
    TABLE
======================================================= -->

<section class="product-category">

    <div class="category-top">

        <div class="category-title">

            <i class="bi bi-file-earmark-text"></i>

            <div>

                <h3>Data Laporan</h3>

                <span>Riwayat transaksi barang masuk dan barang keluar</span>

            </div>

        </div>

        <div class="category-count">

            {{ $laporan->count() }}

            <small>Data</small>

        </div>

    </div>

    <div class="table-responsive">

        <table class="product-table">

            <thead>

                <tr>

                    <th width="150">Tanggal</th>
                    <th width="170">Jenis</th>
                    <th>Produk</th>
                    <th width="120">Jumlah</th>
                    <th>Keterangan</th>

                </tr>

            </thead>

            <tbody>

                @forelse($laporan as $item)

                    <tr>

                        <td>
                            {{ \Carbon\Carbon::parse($item['tanggal'])->format('d M Y') }}
                        </td>

                        <td>

                           @if($item['jenis'] == 'Barang Masuk')

    <span class="badge bg-primary">

        <i class="bi bi-box-arrow-in-down me-1"></i>

        Barang Masuk

    </span>

@else

    <span class="badge badge-keluar">

        <i class="bi bi-box-arrow-up me-1"></i>

        Barang Keluar

    </span>

@endif

                        </td>

                        <td>{{ $item['produk'] }}</td>

                        <td>{{ $item['jumlah'] }}</td>

                        <td>{{ $item['keterangan'] ?: '-' }}</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center py-5">

                            <i class="bi bi-file-earmark-text fs-1 text-secondary"></i>

                            <h5 class="mt-3">
                                Belum ada data laporan
                            </h5>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>

@endsection
```