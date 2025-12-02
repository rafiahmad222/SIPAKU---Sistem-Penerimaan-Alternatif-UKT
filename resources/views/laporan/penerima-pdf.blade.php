<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Penerima Alternatif UKT - {{ $periode->nama_periode }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 5px;
        }

        h3 {
            font-size: 14px;
            margin-top: 20px;
        }

        .info-periode {
            text-align: center;
            margin-bottom: 20px;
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
            background-color: #d4edda;
            border: 2px solid #28a745;
        }

        .status-diterima {
            background-color: #d4edda;
        }

        .status-ditolak {
            background-color: #f8d7da;
        }

        .footer {
            margin-top: 30px;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>

<body>
    <h1>LAPORAN PENERIMA ALTERNATIF UKT</h1>
    <div class="info-periode">
        <h3 style="margin: 5px 0;">{{ $periode->nama_periode }}</h3>
        <p style="margin: 5px 0;">{{ $periode->tahun_ajaran }}</p>
    </div>

    <div class="info-box">
        <strong>Total Penerima (Diterima):</strong> {{ $penerima->where('status', 'Diterima')->count() }} mahasiswa<br>
        <strong>Total Pengajuan:</strong> {{ $penerima->count() }} mahasiswa<br>
        <strong>Metode Seleksi:</strong> AHP & SAW (berdasarkan peringkat tertinggi)
    </div>

    <h3>Daftar Penerima Alternatif UKT</h3>
    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th class="text-center" width="7%">Peringkat</th>
                <th width="10%">NIM</th>
                <th width="20%">Nama Mahasiswa</th>
                <th width="15%">Program Studi</th>
                <th class="text-center" width="10%">Nilai Preferensi</th>
                <th class="text-right" width="11%">UKT Saat Ini</th>
                <th class="text-right" width="11%">UKT Alternatif</th>
                <th class="text-center" width="7%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penerima as $index => $p)
                <tr class="{{ $p->status == 'Diterima' ? 'status-diterima' : 'status-ditolak' }}">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center"><strong>{{ $p->hasilSaw->peringkat ?? '-' }}</strong></td>
                    <td>{{ $p->mahasiswa->nim }}</td>
                    <td>{{ $p->mahasiswa->nama }}</td>
                    <td>{{ $p->mahasiswa->prodi }}</td>
                    <td class="text-center">{{ number_format($p->hasilSaw->nilai_preferensi ?? 0, 4) }}</td>
                    <td class="text-right">
                        {{ $p->ukt_saat_ini ? 'Rp ' . number_format($p->ukt_saat_ini, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-right">
                        {{ $p->nominal_alternatif ? 'Rp ' . number_format($p->nominal_alternatif, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-center">
                        <strong>{{ $p->status }}</strong>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Belum ada data penerima</td>
                </tr>
            @endforelse
        </tbody>=
    </table>

    @if ($penerima->whereNotNull('keterangan')->isNotEmpty())
        <h3 style="margin-top: 30px;">Catatan Tambahan:</h3>
        <table>
            <thead>
                <tr>
                    <th width="15%">NIM</th>
                    <th width="30%">Nama</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penerima->whereNotNull('keterangan') as $p)
                    <tr>
                        <td>{{ $p->mahasiswa->nim }}</td>
                        <td>{{ $p->mahasiswa->nama }}</td>
                        <td>{{ $p->keterangan }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div style="margin-top: 50px;">
        <table style="border: none; width: 100%;">
            <tr style="border: none;">
                <td style="border: none; width: 50%;"></td>
                <td style="border: none; width: 50%; text-align: center;">
                    <p>Mengetahui,</p>
                    <p style="margin-top: 60px;">_______________________</p>
                    <p>Kepala Bagian Keuangan</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>

</html>
