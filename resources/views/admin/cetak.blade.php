<!DOCTYPE html>
<html>
<head>
    <title>Laporan Aspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="container mt-4">
        <h2 class="text-center mb-4">LAPORAN PENGADUAN ASPIRASI SISWA</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama/Kelas</th>
                    <th>Laporan</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $i => $row)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $row->created_at->format('d/m/Y') }}</td>
                    <td>{{ $row->nama }} ({{ $row->kelas }})</td>
                    <td>{{ $row->kategori->nama_kategori }}: {{ $row->ket }}</td>
                    <td>{{ $row->lokasi }}</td>
                    <td>{{ $row->status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>