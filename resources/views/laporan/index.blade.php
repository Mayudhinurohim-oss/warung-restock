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

        <div class="toolbar-box">

            <input
                type="date"
                name="tanggal_awal"
                class="form-control"
                value="{{ request('tanggal_awal') }}">

            <input
                type="date"
                name="tanggal_akhir"
                class="form-control"
                value="{{ request('tanggal_akhir') }}">

            <select name="jenis">

                <option value="">
                    Semua Transaksi
                </option>

                <option value="masuk"
                    {{ request('jenis') == 'masuk' ? 'selected' : '' }}>
                    Barang Masuk
                </option>

                <option value="keluar"
                    {{ request('jenis') == 'keluar' ? 'selected' : '' }}>
                    Barang Keluar
                </option>

            </select>

            <button class="btn-toolbar-search">

                <i class="bi bi-search"></i>

                Tampilkan

            </button>

            <a
                href="{{ route('laporan.index') }}"
                class="btn-toolbar-reset">

                Reset

            </a>

        </div>

    </form>

</div>

@endsection

<!-- =======================================================
    TABLE
======================================================= -->

<section class="product-category">

    <div class="category-top">

        <div class="category-title">

            <i class="bi bi-file-earmark-text"></i>

            <div>

                <h3>
                    Data Laporan
                </h3>

                <span>
                    Riwayat transaksi barang masuk dan barang keluar
                </span>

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

                            <span class="badge bg-secondary">

                                <i class="bi bi-box-arrow-up me-1"></i>

                                Barang Keluar

                            </span>

                        @endif

                    </td>

                    <td>

                        {{ $item['produk'] }}

                    </td>

                    <td>

                        {{ $item['jumlah'] }}

                    </td>

                    <td>

                        {{ $item['keterangan'] ?: '-' }}

                    </td>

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