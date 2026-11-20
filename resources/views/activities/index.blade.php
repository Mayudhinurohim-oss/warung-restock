@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="page-header mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-clock-history me-2"></i>
                Riwayat Aktivitas
            </h2>

            <p class="text-muted mb-0">
                Menampilkan seluruh aktivitas yang terjadi pada sistem.
            </p>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4">

        <div class="card-body">

            <div class="row g-3 mb-4">

                <div class="col-md-5">
                    <input
                        type="text"
                        class="form-control"
                        placeholder="Cari aktivitas...">
                </div>

                <div class="col-md-3">
                    <select class="form-select">
                        <option>Semua Aktivitas</option>
                        <option>Tambah</option>
                        <option>Edit</option>
                        <option>Hapus</option>
                        <option>Barang Masuk</option>
                        <option>Barang Keluar</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="date" class="form-control">
                </div>

                <div class="col-md-2">
                    <input type="date" class="form-control">
                </div>

            </div>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>
                            <th>Waktu</th>
                            <th>Aktivitas</th>
                            <th>Modul</th>
                            <th>Deskripsi</th>
                            <th>Pengguna</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($activities as $activity)

                            <tr>

                                <td>
                                    {{ $activity->created_at->format('d M Y H:i') }}
                                </td>

                                <td>

                                    {{-- badge nanti kita isi --}}

                                </td>

                                <td>
                                    {{ $activity->module }}
                                </td>

                                <td>
                                    {{ $activity->description }}
                                </td>

                                <td>
                                    {{ $activity->user->name ?? '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center py-5">

                                    <i class="bi bi-clock-history display-5 text-secondary"></i>

                                    <p class="mt-3 mb-0">
                                        Belum ada aktivitas.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $activities->links() }}

            </div>

        </div>

    </div>

</div>

@endsection