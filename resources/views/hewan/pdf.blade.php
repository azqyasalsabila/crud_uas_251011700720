<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Hewan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h2, p { text-align: center; margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #444; padding: 5px; }
        th { background: #e9ecef; }
        img { width: 50px; height: 50px; object-fit: cover; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA HEWAN PELIHARAAN</h2>
    <p>Dicetak: {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
        <tr>
            <th>No</th><th>ID Hewan</th><th>Gambar</th><th>Nama Hewan</th>
            <th>Jenis</th><th>Usia</th><th>Pemilik</th><th>Ras/Spesies</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($hewans as $h)
            @php $path = $h->gambar ? storage_path('app/public/'.$h->gambar) : null; @endphp
            <tr>
                <td align="center">{{ $loop->iteration }}</td>
                <td align="center">{{ $h->id_hewan }}</td>
                <td align="center">
                    @if ($path && file_exists($path))
                        <img src="data:{{ mime_content_type($path) }};base64,{{ base64_encode(file_get_contents($path)) }}">
                    @else - @endif
                </td>
                <td>{{ $h->nama_hewan }}</td>
                <td>{{ $h->jenis }}</td>
                <td align="center">{{ $h->usia }} thn</td>
                <td>{{ $h->pemilik }}</td>
                <td>{{ $h->ras_spesies }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
