<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Restock Warung</title>

<style>

body{
    font-family: DejaVu Sans, sans-serif;
    font-size:12px;
    color:#1e293b;
    margin:25px;
}

.header{
    text-align:center;
    padding-bottom:12px;
    margin-bottom:18px;
    border-bottom:2px solid #222;
}

.header h1{
    margin:0;
    font-size:22px;
    color:#111;
}

.header p{
    margin-top:6px;
    font-size:13px;
    color:#555;
}

.info{
    margin-bottom:20px;
    font-size:13px;
}

.summary{
    width:100%;
    border-collapse:separate;
    border-spacing:8px;
    margin-bottom:20px;
}

.summary td{
    border:1px solid #dbeafe;
    background:#f8fbff;
    text-align:center;
    padding:12px;
    border-radius:6px;
}

.summary-title{
    color:#64748b;
    font-size:11px;
}

.summary-value{
    margin-top:6px;
    font-size:16px;
    font-weight:700;
    color:#111;
}

table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:#f3f4f6;
    color:#111;
}

th{
    border:1px solid #cbd5e1;
    padding:10px;
    font-size:12px;
}

td{
    border:1px solid #cbd5e1;
    padding:8px;
    font-size:11px;
}

tbody tr:nth-child(even){
    background:#f8fafc;
}

.center{
    text-align:center;
}

.footer{
    margin-top:20px;
    text-align:right;
    font-size:11px;
    color:#64748b;
}

</style>

</head>
<body>

<div class="header">
    <h1>SISTEM RESTOCK STOK BARANG</h1>
    <p>Laporan Transaksi Barang</p>
</div>

<div class="info">
    <strong>Periode :</strong>
    {{ $tanggalAwal ?: '-' }}
    s/d
    {{ $tanggalAkhir ?: '-' }}
</div>

<table class="summary">
    <tr>
        <td>
            <div class="summary-title">Barang Masuk</div>
            <div class="summary-value">{{ $totalBarangMasuk }}</div>
        </td>

        <td>
            <div class="summary-title">Barang Keluar</div>
            <div class="summary-value">{{ $totalBarangKeluar }}</div>
        </td>

        <td>
            <div class="summary-title">Total Transaksi</div>
            <div class="summary-value">{{ $totalTransaksi }}</div>
        </td>

        <td>
            <div class="summary-title">Total Item</div>
            <div class="summary-value">{{ $totalJumlahBarang }}</div>
        </td>
    </tr>
</table>

<table>

<thead>

<tr>
    <th width="40">No</th>
    <th width="90">Tanggal</th>
    <th width="120">Jenis</th>
    <th>Produk</th>
    <th width="70">Jumlah</th>
    <th width="140">Keterangan</th>
</tr>

</thead>

<tbody>

@forelse($laporan as $item)

<tr>

<td class="center">{{ $loop->iteration }}</td>

<td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}</td>

<td>{{ $item['jenis'] }}</td>

<td>{{ $item['produk'] }}</td>

<td class="center">{{ $item['jumlah'] }}</td>

<td>{{ $item['keterangan'] ?: '-' }}</td>

</tr>

@empty

<tr>
<td colspan="6" class="center">
Tidak ada data.
</td>
</tr>

@endforelse

</tbody>

</table>

<div class="footer">
Dicetak pada {{ now()->setTimezone('Asia/Jakarta')->format('d F Y H:i') }}
</div>

</body>
</html>