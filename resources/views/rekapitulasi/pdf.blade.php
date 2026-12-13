
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Rekapitulasi Kehadiran Siswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #ec4899;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0 0 6px;
            font-size: 19px;
            color: #831843;
        }

        .header h3 {
            margin: 0 0 5px;
            font-size: 14px;
        }

        .header p {
            margin: 3px;
            color: #475569;
        }

        .info {
            margin-bottom: 15px;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th {
            background: #831843;
            color: white;
            padding: 9px 5px;
            border: 1px solid #831843;
            text-align: center;
        }

        td {
            border: 1px solid #f5bfd9;
            padding: 8px 5px;
        }

        tbody tr:nth-child(even) {
            background: #fdf2f8;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 35px;
            width: 100%;
        }

        .signature {
            width: 230px;
            float: right;
            text-align: center;
            line-height: 1.7;
        }

        .signature-space {
            height: 65px;
        }

        .note {
            margin-top: 20px;
            color: #64748b;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>HADIRSMART</h2>
        <h3>REKAPITULASI KEHADIRAN SISWA</h3>
        <p>Sistem Informasi Kehadiran Siswa</p>
    </div>

    <div class="info">
        <table style="border: none; margin: 0;">
            <tr>
                <td style="border: none; width: 100px;">Nama Kelas</td>
                <td style="border: none;">: {{ $kelas->nama_kelas }}</td>
                <td style="border: none; width: 100px;">Periode</td>
                <td style="border: none;">
                    : {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}
                    {{ $tahun }}
                </td>
            </tr>

            <tr>
                <td style="border: none;">Jumlah Hari</td>
                <td style="border: none;">: {{ $totalHari }} hari tercatat</td>
                <td style="border: none;">Jumlah Siswa</td>
                <td style="border: none;">: {{ $rows->count() }} siswa</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">NIS</th>
                <th width="35%">Nama Siswa</th>
                <th width="11%">Hadir</th>
                <th width="11%">Izin</th>
                <th width="11%">Sakit</th>
                <th width="11%">Alfa</th>
            </tr>
        </thead>

        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td class="center">{{ $row['no'] }}</td>
                    <td class="center">{{ $row['nis'] }}</td>
                    <td>{{ $row['nama'] }}</td>
                    <td class="center">{{ $row['hadir'] }}</td>
                    <td class="center">{{ $row['izin'] }}</td>
                    <td class="center">{{ $row['sakit'] }}</td>
                    <td class="center">{{ $row['alfa'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">
                        Belum ada data siswa untuk kelas ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="note">
        Keterangan: Data diambil berdasarkan catatan kehadiran
        pada kelas dan periode yang dipilih.
    </div>

    <div class="footer">
        <div class="signature">
            Dicetak pada: {{ date('d-m-Y') }}
            <br>
            Mengetahui,
            <br>
            Guru / Wali Kelas

            <div class="signature-space"></div>

            (........................................)
        </div>
    </div>

</body>
</html>