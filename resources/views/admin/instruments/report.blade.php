<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Laporan produk</title>
<style>
body { font: 12px DejaVu Sans, sans-serif; color: #2c2621; }
h1 { font-family: DejaVu Serif, serif; border-bottom: 2px solid #8c7a6b; padding-bottom: 10px; }
table { width: 100%; border-collapse: collapse; }
th, td { text-align: left; padding: 8px; border-bottom: 1px solid #ccc; }
th { background: #e6dfd4; }
</style></head>
<body>
<h1>Viznoe Music</h1>
<h2>Laporan Produk Alat Musik</h2>
<p>Jumlah produk: {{ $instruments->count() }}</p>
<table><thead><tr><th>No.</th><th>Nama produk</th><th>Merek</th><th>Jenis</th><th>Harga</th></tr></thead>
<tbody>@foreach ($instruments as $item)
<tr><td>{{ $loop->iteration }}</td><td>{{ $item->name }}</td><td>{{ $item->brand }}</td><td>{{ $item->type }}</td><td>Rp {{ number_format($item->price, 0, ',', '.') }}</td></tr>
@endforeach</tbody></table>
</body></html>
