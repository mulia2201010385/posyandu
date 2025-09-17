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
            @foreach($laporans as $r)
                <tr>
                    <td>{{ $r->banjar }}</td>
                    <td>{{ $r->keterangan }}</td>
                    <td>{{ $r->tgl }}</td>
                    <td>

                     @if($r->image)
                        <img style="height:300px; max-width:300px;" src="{{ public_path('storage/' . $r->image) }}" alt="Foto">
                    @else
                        -
                    @endif
                        
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>