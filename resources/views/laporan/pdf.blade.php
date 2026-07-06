<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 6px; }
        th { background: #eee; }
        .right { text-align: right; }
        .summary { margin-top: 20px; }
    </style>
</head>
<body>

<h2>Laporan Keuangan</h2>
<p style="text-align:center;">Aplikasi Monitoring Keuangan Pribadi</p>

<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Deskripsi</th>
            <th>Jenis</th>
            <th>Nominal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transaksi as $item)
        <tr>
            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
            <td>{{ $item->kategori->nama ?? '-' }}</td>
            <td>{{ $item->deskripsi }}</td>
            <td>{{ ucfirst($item->jenis) }}</td>
            <td class="right">Rp {{ number_format($item->nominal,0,',','.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="summary">
    <p><strong>Total Pemasukan:</strong> Rp {{ number_format($totalPemasukan,0,',','.') }}</p>
    <p><strong>Total Pengeluaran:</strong> Rp {{ number_format($totalPengeluaran,0,',','.') }}</p>
    <p><strong>Saldo Bersih:</strong> Rp {{ number_format($saldoBersih,0,',','.') }}</p>
</div>

</body>
</html>