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
                <th>Tanggal Lahir</th>
                <th>Tanggal Posyandu</th>
                <th>JK</th>
                <th>BB</th>
                <th>TB</th>
                <th>TTD</th>
                <th>LILA</th>
                <th>LP</th>
                <th>IMT</th>
            </tr>
        </thead>
        <tbody>
            @foreach($remaja as $r)
                @foreach($r->hasils as $hasil)
                <tr>
                    <td>{{ $r->no }}</td>
                    <td>{{ $r->banjar }}</td>
                    <td>{{ $r->nik }}</td>
                    <td>{{ $r->nama }}</td>
                    <td>{{ $r->tgl_lahir }}</td>
                    <td>{{ $hasil->tgl_posyandu }}</td>
                    <td>{{ $r->jenis_kelamin }}</td>
                    <td>{{ $hasil->bb }}</td>
                    <td>{{ $hasil->tb }}</td>
                    <td>{{ $hasil->ttd1 }}/{{ $hasil->ttd2 }}</td>
                    <td>{{ $hasil->lila }}</td>
                    <td>{{ $hasil->lp }}</td>
                    <td>{{ $hasil->imt }}</td>
                </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</body>
</html>