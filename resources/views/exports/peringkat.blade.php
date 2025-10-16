<table>
    <thead>
        <!-- Judul Laporan -->
        <tr>
            <th colspan="7" style="font-weight: bold; font-size: 16px; text-align: center;">
                Hasil Akhir Perankingan Penerima Bantuan Desa
            </th>
        </tr>
        <tr>
            <th colspan="7" style="font-size: 12px; text-align: center;">
                Berdasarkan Metode Fuzzy Simple Additive Weighting (Fuzzy SAW)
            </th>
        </tr>
        <tr>
            <th colspan="7" style="font-size: 10px; text-align: center;">
                Tanggal Dibuat: {{ date('d F Y') }}
            </th>
        </tr>
        
        <!-- Baris Kosong untuk Spasi -->
        <tr>
            <th colspan="7"></th>
        </tr>

        <!-- Header Tabel -->
        <tr style="background-color: #f2f2f2;">
            <th style="font-weight: bold; text-align: center;">Peringkat</th>
            <th style="font-weight: bold;">Nama Lengkap</th>
            <th style="font-weight: bold;">NIK</th>
            <th style="font-weight: bold;">No. KK</th>
            <th style="font-weight: bold;">Alamat</th>
            <th style="font-weight: bold; text-align: center;">RT</th>
            <th style="font-weight: bold; text-align: right;">Skor Akhir (V)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($peringkat as $penduduk)
        <tr>
            <td style="text-align: center;">{{ $loop->iteration }}</td>
            <td>{{ $penduduk->nama_lengkap }}</td>
            <td>'{{ $penduduk->nik }}</td>
            <td>'{{ $penduduk->kk }}</td>
            <td>{{ $penduduk->alamat }}</td>
            <td style="text-align: center;">{{ $penduduk->rt->nomor_rt }}</td>
            <td style="text-align: right;">{{ number_format($penduduk->skor_akhir, 4) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>