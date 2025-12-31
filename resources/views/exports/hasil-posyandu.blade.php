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
            @foreach($records as $r)
                
                <tr>
                    <td>{{ $r->banjar }}</td>
                    <td>{{ $r->nik }}</td>
                    <td>{{ $r->nama }}</td>
                    <td>{{ $r->tgl_lahir }}</td>
                    <td>{{ $r->tgl_posyandu }}</td>
                    <td>{{ $r->jenis_kelamin }}</td>
                    <td>{{ $r->bb }}</td>
                    <td>{{ $r->tb }}</td>
                    <td>{{ $r->ttd1 }}/{{ $r->ttd2 }}</td>
                    <td>{{ $r->lila }}</td>
                    <td>{{ $r->lp }}</td>
                    <td>{{ $r->imt }}</td>
                </tr>
                @endforeach
        </tbody>
    </table>
</body>
</html>