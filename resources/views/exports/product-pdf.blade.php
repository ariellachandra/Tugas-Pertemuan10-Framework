<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1, h2, h3 { text-align: center; margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        th { background-color: #f2f2f2; }
        .footer { margin-top: 40px; width: 100%; text-align: center; }
    </style>
</head>
<body>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;" border="0">
        <tr>
            <td style="width: 80px; border: none;">
                <img src="{{ public_path('images/logo.png') }}" alt="Logo PT. CHANDRA JAYA ABADI" width="80">
            </td>

            <td style="text-align: center; vertical-align: middle; border: none;">
                <h1 style="margin: 0;">PT. CHANDRA JAYA ABADI</h1>
                <h2 style="margin: 0; color: red;">Rekap Laporan Stok Barang Gudang</h2>
                <h3 style="margin: 0;">Periode: {{ $periode }}</h3>
            </td>
        </tr>
</table>


    <table>
        <thead>
            <tr>
                <th>ID Produk</th>
                <th>Nama Produk</th>
                <th>Unit</th>
                <th>Deskripsi</th>
                <th>Stok</th>
                <th>Supplier</th>
                <th>Tanggal Barang Masuk</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->product_name }}</td>
                    <td>{{ $p->unit }}</td>
                    <td>{{ $p->information }}</td>
                    <td>{{ $p->qty }}</td>
                    <td>{{ $p->producer }}</td>
                    <td>{{ $p->created_at->format('d-m-Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p style="justify-content: left;">* Daftar ini memuat informasi stok barang beserta supplier dan tanggal masuk</p>

    <div class="footer">

        <table style="margin-top:40px;">
            <tr>
                <td style="width: 50%; text-align: center;">Diketahui Oleh,</td>
                <td style="width: 50%; text-align: center;">Dibuat Oleh,</td>
            </tr>
            <tr><td colspan="2" style="height: 60px;"></td></tr>
            <tr>
                <td style="text-align: center;">Kepala Gudang</td>
                <td style="text-align: center;">Admin Logistik</td>
            </tr>
        </table>
    </div>
</body>
</html>
