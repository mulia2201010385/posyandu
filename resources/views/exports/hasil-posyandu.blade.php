<!DOCTYPE html>
<html>
<head>
    <title>Export Remaja & Hasil</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 4px; }
    </style>
</head>
<body>
    <h2>Data Remaja & Hasil</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Banjar</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Tanggal Posyandu</th>
                <th>BB</th>
                <th>TB</th>
                <th>TTD</th>
                <th>LILA</th>
                <th>LP</th>
                <th>IMT</th>
            </tr>
        </thead>
        <tbody>
                @foreach($records as $h)
                <tr>
                    <td>{{ $loop->iteration}}</td>
                    <td>{{ $h->banjar }}</td>
                    <td>{{ $h->nik }}</td>
                    <td>{{ $h->nama_remaja }}</td>
                    <td>{{ $h->tgl_posyandu }}</td>
                    <td>{{ $h->bb }}</td>
                    <td>{{ $h->tb }}</td>
                    <td>{{ $h->ttd }}</td>
                    <td>{{ $h->lila }}</td>
                    <td>{{ $h->lp }}</td>
                    <td>{{ $h->imt }}</td>
                </tr>
                @endforeach
        </tbody>
    </table>
</body>
</html>