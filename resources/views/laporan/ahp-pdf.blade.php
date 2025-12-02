<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan AHP - {{ $periode->nama_periode }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 5px 0;
        }

        .info-box {
            background-color: #f5f5f5;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        table th {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .consistent {
            color: green;
            font-weight: bold;
        }

        .inconsistent {
            color: red;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>LAPORAN HASIL PERHITUNGAN AHP</h2>
        <h3>Sistem Pendukung Keputusan Penentuan Penerimaan Alternatif UKT Mahasiswa</h3>
        <p><strong>Periode:</strong> {{ $periode->nama_periode }} ({{ $periode->tahun_ajaran }})</p>
    </div>

    <div class="info-box">
        <strong>Consistency Ratio (CR):</strong> {{ number_format($cr, 4) }}<br>
        <strong>Status Konsistensi:</strong>
        @if ($is_consistent)
            <span class="consistent">KONSISTEN (CR &lt; 0.1)</span>
        @else
            <span class="inconsistent">TIDAK KONSISTEN (CR &ge; 0.1)</span>
        @endif
    </div>

    <h3>Bobot Prioritas Kriteria</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Kriteria</th>
                <th>Sifat</th>
                <th>Bobot Priority</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bobot as $index => $b)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $b->kriteria->kode_kriteria }}</td>
                    <td>{{ $b->kriteria->nama_kriteria }}</td>
                    <td>{{ $b->kriteria->sifat }}</td>
                    <td>{{ number_format($b->bobot, 4) }}</td>
                    <td>{{ number_format($b->bobot * 100, 2) }}%</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" style="text-align: right;"><strong>Total</strong></td>
                <td><strong>{{ number_format($bobot->sum('bobot'), 4) }}</strong></td>
                <td><strong>100%</strong></td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 20px; font-size: 11px; color: #666;">
        <strong>Keterangan:</strong>
        <ul>
            <li><strong>Benefit:</strong> Semakin tinggi nilai, semakin baik (contoh: IPK, Jumlah Tanggungan)</li>
            <li><strong>Cost:</strong> Semakin rendah nilai, semakin baik (contoh: Pendapatan, UKT, Beasiswa)</li>
            <li><strong>Consistency Ratio (CR):</strong> Nilai yang menunjukkan tingkat konsistensi perbandingan
                berpasangan. CR &lt; 0.1 menunjukkan perbandingan konsisten.</li>
        </ul>
    </div>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d F Y, H:i:s') }}</p>
    </div>
</body>

</html>
