@extends('layouts.admin')

@section('content')

<!-- =======================================================
    ACTIVITY HEADER
======================================================= -->

<div class="product-header">

    <div class="product-header-left">

        <div class="product-icon">
            <i class="bi bi-clock-history"></i>
        </div>

        <div>

            <h1 class="product-title">
                Riwayat Aktivitas
            </h1>

            <p class="product-subtitle">
                Lihat seluruh aktivitas yang terjadi pada sistem.
            </p>

        </div>

    </div>

    <div class="toolbar">

        <form action="{{ route('activities.index') }}" method="GET">

            <div class="toolbar-box">

                <div class="toolbar-search">

                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari aktivitas..."
                        value="{{ request('search') }}">

                </div>

                <select name="activity">

                    <option value="">Semua Aktivitas</option>

                    <option value="create">Tambah</option>

                    <option value="update">Edit</option>

                    <option value="delete">Hapus</option>

                    <option value="in">Barang Masuk</option>

                    <option value="out">Barang Keluar</option>

                </select>

                <button class="btn-toolbar-search">

                    <i class="bi bi-search"></i>

                    Cari

                </button>

                <a
                    href="{{ route('activities.index') }}"
                    class="btn-toolbar-reset">

                    Reset

                </a>

            </div>

        </form>

    </div>

</div>

<section class="product-category">

    <div class="category-top">

        <div class="category-title">

            <i class="bi bi-clock-history"></i>

            <div>

                <h3>
                    Riwayat Aktivitas
                </h3>

                <span>
                    Aktivitas terbaru sistem
                </span>

            </div>

        </div>

    </div>

    <div class="table-responsive">

        <table class="product-table">

            <thead>

                <tr>

                    <th width="180">Waktu</th>

                    <th width="130">Aktivitas</th>

                    <th width="120">Modul</th>

                    <th>Deskripsi</th>

                    <th width="140">Pengguna</th>

                </tr>

            </thead>

            <tbody>

                {{-- nanti kita isi datanya --}}

            </tbody>

        </table>

    </div>

</section>

@endsection