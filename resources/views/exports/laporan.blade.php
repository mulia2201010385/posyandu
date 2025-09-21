<!DOCTYPE html>
<html>
<head>
    <title>Export Dokumentasi</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 4px; }
    </style>
</head>
<body>
    <h2>Data Dokumentasi</h2>
    <table>
        <thead>
            <tr>
                <th>Banjar</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
                <th>Foto</th>
                
            </tr>
        </thead>
        <tbody>
           @foreach($remaja as $r)
                <tr>
                    <td>{{ $r->nama }}</td>
                    <td>{{ $r->hasils->first()->tgl_posyandu ?? '-' }}</td>
                    <td>{{ $r->hasils->first()->bb ?? '-' }}</td>
                    <!-- dst -->
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>