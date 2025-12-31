<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pembelian PMT</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Laporan Pembelian PMT</h2>
    <table>
        <thead>
            <tr>
                <th>Banjar</th>
                <th>Tanggal Posyandu</th>
                <th>Nama Barang</th>
                <th>Qty</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Total</th>
            </tr>
        </thead>


        <tbody>
            @foreach ($records as $row)
                <tr>
                    <td>{{ $row->banjar }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->waktu_posyandu)->format('d-m-Y') }}</td>
                    <td>{{ $row->nama_barang }}</td>
                    <td>{{ $row->qty }}</td>
                    <td>{{ $row->satuan }}</td>
                    <td>Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
           <h4>Total: <span>


            <?php
                // dd($records->banjar);
                $shopping =  \App\Models\Pembelian::where('banjar', $banjar)->get();
                // dd($shopping);
                $t = $shopping->sum('total');

                $total = number_format($t, 0, ',', '.');
                echo $total;
            ?>

        </span></h4>
</body>
</html>