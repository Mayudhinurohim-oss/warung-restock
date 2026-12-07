<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Restock Warung</title>

    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
            color:#222;
        }

        h2{
            text-align:center;
            margin-bottom:0;
        }

        p{
            text-align:center;
            margin-top:4px;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th,
        table td{
            border:1px solid #000;
            padding:8px;
        }

        table th{
            background:#f2f2f2;
        }

        .text-center{
            text-align:center;
        }

        .footer{
            margin-top:20px;
            font-size:11px;
            text-align:right;
        }
    </style>

</head>
<body>

<h2>LAPORAN RESTOCK WARUNG</h2>

<p>
    Periode :
    {{ $tanggalAwal ?: '-' }}
    s/d
    {{ $tanggalAkhir ?: '-' }}
</p>

<table>

    <thead>

    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Jenis</th>
        <th>Produk</th>
        <th>Jumlah</th>
        <th>Keterangan</th>
    </tr>

    </thead>

    <tbody>

    @foreach($laporan as $item)

        <tr>

            <td class="text-center">
                {{ $loop->iteration }}
            </td>

            <td>
                {{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}
            </td>

            <td>
                {{ $item['jenis'] }}
            </td>

            <td>
                {{ $item['produk'] }}
            </td>

            <td class="text-center">
                {{ $item['jumlah'] }}
            </td>

            <td>
                {{ $item['keterangan'] ?: '-' }}
            </td>

        </tr>

    @endforeach

    </tbody>

</table>

<div class="footer">
    Dicetak :
    {{ now()->format('d/m/Y H:i') }}
</div>

</body>
</html>