
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kehadiran Siswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
        }

        h2, .subtitle {
            text-align: center;
        }

        .tanggal-cetak {
            text-align: right;
            margin-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #333;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #d1fae5;
        }

        .center {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>LAPORAN KEHADIRAN SISWA</h2>
    <p class="subtitle">SISTEM INFORMASI KEHADIRAN SISWA (HADIRSMART)</p>

    <p class="tanggal-cetak">
        Tanggal cetak: {{ date('d-m-Y H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($records as $index => $record)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $record->tanggal }}</td>
                    <td>{{ $record->siswa->nis ?? '-' }}</td>
                    <td>{{ $record->siswa->nama_lengkap ?? '-' }}</td>
                    <td>{{ $record->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ ucfirst($record->status ?? '-') }}</td>
                    <td>{{ $record->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">
                        Tidak ada data kehadiran.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>