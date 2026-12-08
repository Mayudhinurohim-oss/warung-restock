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

</div>

<!-- =======================================================
    TOOLBAR
======================================================= -->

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

                <option value="">
                    Semua Aktivitas
                </option>

                <option value="create"
                    {{ request('activity')=='create' ? 'selected' : '' }}>
                    Tambah
                </option>

                <option value="update"
                    {{ request('activity')=='update' ? 'selected' : '' }}>
                    Edit
                </option>

                <option value="delete"
                    {{ request('activity')=='delete' ? 'selected' : '' }}>
                    Hapus
                </option>

                <option value="in"
                    {{ request('activity')=='in' ? 'selected' : '' }}>
                    Barang Masuk
                </option>

                <option value="out"
                    {{ request('activity')=='out' ? 'selected' : '' }}>
                    Barang Keluar
                </option>

                <option value="download"
                      {{ request('activity')=='download' ? 'selected' : '' }}>
                    Download PDF
                </option>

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

<!-- =======================================================
    TABLE
======================================================= -->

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

        <div class="category-count">

            {{ $activities->total() }}

            <small>Aktivitas</small>

        </div>

    </div>

    <div class="table-responsive">

        <table class="product-table">

            <thead>

                <tr>

                    <th width="180">
                        Waktu
                    </th>

                    <th width="140">
                        Aktivitas
                    </th>

                    <th width="200">
                        Modul
                    </th>

                    <th>
                        Deskripsi
                    </th>

                    <th width="170">
                        Pengguna
                    </th>

                </tr>

            </thead>

            <tbody>

            @if($activities->count())

    @foreach($activities as $activity)

    <tr>

        <td>

            {{ $activity->created_at->format('d M Y') }}

            <br>

            <small class="text-muted">

                {{ $activity->created_at->format('H:i') }}

            </small>

        </td>

      <td>

    @switch($activity->activity)

        @case('create')

            <span class="badge bg-success">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah
            </span>

            @break

        @case('update')

            <span class="badge bg-warning text-dark">
                <i class="bi bi-pencil-square me-1"></i>
                Edit
            </span>

            @break

        @case('delete')

            <span class="badge bg-danger">
                <i class="bi bi-trash me-1"></i>
                Hapus
            </span>

            @break

        @case('in')

            <span class="badge bg-primary">
                <i class="bi bi-box-arrow-in-down me-1"></i>
                Barang Masuk
            </span>

            @break

       @case('out')

    <span class="badge bg-primary">
        <i class="bi bi-box-arrow-up me-1"></i>
        Barang Keluar
    </span>

    @break

@case('download')

    <span class="badge bg-danger">
        <i class="bi bi-file-earmark-pdf me-1"></i>
        Download PDF
    </span>

    @break

        @default

            <span class="badge bg-dark">
                {{ ucfirst($activity->activity) }}
            </span>

    @endswitch

</td>
        <td>

            <span class="badge-category">

                {{ $activity->module }}

            </span>

        </td>

        <td>

            {{ $activity->description }}

        </td>

        <td>

            {{ $activity->user->name ?? '-' }}

        </td>

    </tr>

    @endforeach

@else

<tr>

    <td colspan="5" class="text-center py-5">

        <i class="bi bi-clock-history fs-1 text-secondary"></i>

        <h5 class="mt-3">

            Belum ada riwayat aktivitas

        </h5>

        <p class="text-muted mb-0">

            Aktivitas akan muncul setelah pengguna melakukan aksi pada sistem.

        </p>

    </td>

</tr>

@endif

</tbody>

        </table>

    </div>

    <div class="d-flex justify-content-end mt-4">

        {{ $activities->links() }}

    </div>

</section>

@endsection