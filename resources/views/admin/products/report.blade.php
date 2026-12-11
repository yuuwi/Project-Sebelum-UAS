<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2, h4 { text-align: center; margin: 0; }
        h2 { color: #146c43; }
        .sub { text-align: center; color: #666; margin: 4px 0 14px; }
        hr { border: 0; border-top: 2px solid #146c43; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #146c43; color: #fff; padding: 6px; border: 1px solid #0f5132; }
        td { padding: 5px 6px; border: 1px solid #bbb; }
        tr:nth-child(even) td { background: #f3f8f5; }
        .r { text-align: right; } .c { text-align: center; }
        tfoot td { font-weight: bold; background: #e2efe8 !important; }
        .foot { margin-top: 18px; text-align: right; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <h2>TOKO SEMBAKO AGUNG</h2>
    <h4>Laporan Data Produk</h4>
    <div class="sub">Dicetak pada {{ $tanggal }}</div>
    <hr>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th><th>Nama Barang</th><th width="12%">Kategori</th>
                <th width="15%">Harga Beli</th><th width="15%">Harga Jual</th><th width="8%">Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td>{{ $p->nama_barang }}</td>
                    <td>{{ $p->kategori }}</td>
                    <td class="r">Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</td>
                    <td class="r">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                    <td class="c">{{ $p->stok }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="r">Total Jenis Produk / Total Stok</td>
                <td colspan="2" class="c">{{ $products->count() }} produk</td>
                <td class="c">{{ $products->sum('stok') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="foot">Dokumen ini dibuat otomatis oleh sistem.</div>
</body>
</html>
