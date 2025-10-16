<!DOCTYPE html>
<html>
<head>
    <title>Hasil Perankingan Penerima Bantuan</title>
    <style>
        body { font-family: sans-serif; margin: 25px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0; font-size: 14px; color: #555; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Hasil Akhir Perankingan Penerima Bantuan Desa</h1>
        <p>Berdasarkan Metode Fuzzy Simple Additive Weighting (Fuzzy SAW)</p>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Peringkat</th>
                <th>Nama Lengkap</th>
                <th>NIK</th>
                <th>No. KK</th>
                <th>Alamat</th>
                <th>RT</th>
                <th>Skor Akhir (V)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peringkat as $penduduk)
            <tr>
                <td style="text-align: center; font-weight: bold;">{{ $loop->iteration }}</td>
                <td>{{ $penduduk->nama_lengkap }}</td>
                <td>'{{ $penduduk->nik }}</td>
                <td>'{{ $penduduk->kk }}</td>
                <td>{{ $penduduk->alamat }}</td>
                <td style="text-align: center;">{{ $penduduk->rt->nomor_rt }}</td>
                <td style="text-align: right;">{{ number_format($penduduk->skor_akhir, 4) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Tidak ada data untuk ditampilkan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>