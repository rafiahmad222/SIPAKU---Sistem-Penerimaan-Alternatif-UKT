<!DOCTYPE html>
<html>

<head>
    <title>Laporan Peringkat SAW - {{ $periode->nama_periode }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h1 {
            text-align: center;
            font-size: 18px;
        }

        h3 {
            font-size: 14px;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .info-box {
            padding: 10px;
            margin: 10px 0;
            background-color: #e3f2fd;
            border: 1px solid #2196f3;
        }

        .rank-1 {
            background-color: #fff9c4;
            font-weight: bold;
        }

        .rank-2 {
            background-color: #fff59d;
        }

        .rank-3 {
            background-color: #ffeb3b;
        }
    </style>
</head>

<body>
    <h1>LAPORAN PERINGKAT MAHASISWA (SAW)</h1>
    <h3>Periode: {{ $periode->nama_periode }}</h3>
    <p>{{ $periode->semester }} {{ $periode->tahun_ajaran }}</p>

    <div class="info-box">
        <strong>Total Mahasiswa:</strong> {{ $hasil->count() }} mahasiswa<br>
        <strong>Metode:</strong> Simple Additive Weighting (SAW)<br>
        <strong>Status Perhitungan:</strong> Selesai
    </div>

    <h3>Daftar Peringkat Mahasiswa</h3>
    <table>
        <thead>
            <tr>
                <th class="text-center" width="8%">Peringkat</th>
                <th width="15%">NIM</th>
                <th width="30%">Nama Mahasiswa</th>
                <th width="22%">Program Studi</th>
                <th class="text-center" width="15%">Nilai Preferensi</th>
                <th width="10%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($hasil as $h)
                <tr class="{{ $h->peringkat <= 3 ? 'rank-' . $h->peringkat : '' }}">
                    <td class="text-center">{{ $h->peringkat }}</td>
                    <td>{{ $h->mahasiswa->nim }}</td>
                    <td>{{ $h->mahasiswa->nama }}</td>
                    <td>{{ $h->mahasiswa->prodi }}</td>
                    <td class="text-center">{{ number_format($h->nilai_preferensi, 6) }}</td>
                    <td class="text-center">
                        @if ($h->peringkat == 1)
                            ⭐ Rank 1
                        @elseif($h->peringkat <= 3)
                            Top 3
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="margin-top: 30px;">Keterangan:</h3>
    <ul style="font-size: 11px;">
        <li>Nilai Preferensi dihitung menggunakan metode SAW (Simple Additive Weighting)</li>
        <li>Semakin tinggi nilai preferensi, semakin layak mahasiswa menerima alternatif UKT</li>
        <li>Peringkat 1-3 ditandai dengan warna kuning untuk kemudahan identifikasi</li>
    </ul>

    <p style="margin-top: 30px; font-size: 10px;">Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
</body>

</html>
