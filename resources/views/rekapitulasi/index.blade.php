
@extends('layouts.presensia')

@section('content')

<style>
    .rekap-container {
        width: 100%;
        color: #18181B;
    }

    .rekap-header {
        margin-bottom: 25px;
    }

    .rekap-header h2 {
        font-size: 26px;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .rekap-header p {
        color: #71717A;
        margin: 0;
        font-size: 15px;
    }

    .rekap-card {
        background: #FFFFFF;
        border: 1px solid #E4E4E7;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 24px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.03);
    }

    .rekap-card h3 {
        font-size: 19px;
        margin: 0 0 20px;
        font-weight: 700;
    }

    .filter-group {
        margin-bottom: 17px;
    }

    .filter-group label {
        display: block;
        font-size: 15px;
        margin-bottom: 8px;
        color: #27272A;
        font-weight: 500;
    }

    .filter-group select,
    .filter-group input {
        width: 100%;
        height: 48px;
        padding: 0 14px;
        border: 1px solid #E4E4E7;
        border-radius: 9px;
        background: #FFFFFF;
        color: #18181B;
        font-size: 14px;
        outline: none;
    }

    .filter-group select:focus,
    .filter-group input:focus {
        border-color: #DC2626;
        box-shadow: 0 0 0 3px rgba(220,38,38,.10);
    }

    .button-group {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 13px 20px;
        border: none;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-primary {
        background: #DC2626;
        color: #FFFFFF;
    }

    .btn-primary:hover {
        background: #B91C1C;
    }

    .btn-reset {
        background: #27272A;
        color: #FFFFFF;
    }

    .btn-reset:hover {
        background: #3F3F46;
    }

    .btn-pdf {
        background: #DC2626;
        color: #FFFFFF;
    }

    .btn-pdf:hover {
        background: #B91C1C;
    }

    .result-description {
        color: #71717A;
        font-size: 14px;
        margin-top: -13px;
        margin-bottom: 20px;
    }

    .empty-state {
        padding: 30px 15px;
        text-align: center;
        color: #71717A;
    }

    .empty-icon {
        font-size: 38px;
        margin-bottom: 12px;
    }

    .empty-state strong {
        display: block;
        color: #27272A;
        font-size: 16px;
        margin-bottom: 8px;
    }

    .empty-state p {
        font-size: 14px;
        margin: 0;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .rekap-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .rekap-table th {
        background: #F4F4F5;
        color: #3F3F46;
        font-size: 13px;
        padding: 14px 12px;
        text-align: left;
        white-space: nowrap;
    }

    .rekap-table td {
        padding: 14px 12px;
        font-size: 13px;
        border-bottom: 1px solid #E4E4E7;
        color: #3F3F46;
    }

    .rekap-table tbody tr:hover {
        background: #FAFAFA;
    }

    .rekap-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }

    .summary-box {
        background: #FAFAFA;
        border: 1px solid #E4E4E7;
        border-radius: 10px;
        padding: 16px;
    }

    .summary-box span {
        display: block;
        color: #71717A;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .summary-box strong {
        color: #18181B;
        font-size: 21px;
    }

    .predikat {
        display: inline-block;
        background: #FEE2E2;
        color: #B91C1C;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    @media(max-width: 600px) {
        .rekap-card {
            padding: 17px;
        }

        .rekap-header h2 {
            font-size: 22px;
        }

        .rekap-summary {
            grid-template-columns: 1fr;
        }

        .button-group .btn {
            flex: 1;
        }
    }
</style>

<div class="rekap-container">

    <!-- JUDUL -->
    <div class="rekap-header">
        <h2>Rekapitulasi Kehadiran</h2>
        <p>Ringkasan kehadiran siswa berdasarkan kelas dan bulan.</p>
    </div>

    <!-- FORM FILTER -->
    <div class="rekap-card">

        <form method="GET" action="{{ route('rekapitulasi.index') }}">

            <div class="filter-group">
                <label for="kelas_id">Pilih Kelas</label>

                <select name="kelas_id" id="kelas_id" required>
                    <option value="">-- Pilih Kelas --</option>

                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}"
                            {{ (string) request('kelas_id', $selectedKelasId ?? '') === (string) $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="filter-group">
                <label for="bulan">Bulan</label>

                <input
                    type="month"
                    name="bulan"
                    id="bulan"
                    value="{{ request('bulan', $bulan ?? now()->format('Y-m')) }}"
                    required
                >
            </div>

            <div class="button-group">

                <button type="submit" class="btn btn-primary">
                    Tampilkan Rekap
                </button>

                <a href="{{ route('rekapitulasi.index') }}"
                   class="btn btn-reset">
                    Reset
                </a>

            </div>

        </form>

    </div>

    <!-- HASIL REKAPITULASI -->
    <div class="rekap-card">

        <h3>Hasil Rekapitulasi</h3>

        @php
            $rows = $rekap['rows'] ?? [];
        @endphp

        @if(count($rows) > 0)

            <p class="result-description">
                Rekapitulasi kehadiran siswa untuk
                {{ $rekap['kelas']->nama_kelas ?? 'kelas terpilih' }}
                pada bulan
                {{ $rekap['periodeLabel'] ?? ($rekap['bulan'] ?? request('bulan')) }}.
            </p>

            <!-- RINGKASAN -->
            <div class="rekap-summary">

                <div class="summary-box">
                    <span>Jumlah Siswa</span>
                    <strong>{{ count($rows) }}</strong>
                </div>

                <div class="summary-box">
                    <span>Total Hari</span>
                    <strong>{{ $rekap['totalHari'] ?? 0 }}</strong>
                </div>

                <div class="summary-box">
                    <span>Rata-rata Kehadiran</span>
                    <strong>{{ $rekap['rataPersentase'] ?? 0 }}%</strong>
                </div>

            </div>

            <!-- TABEL -->
            <div class="table-wrapper">

                <table class="rekap-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Hadir</th>
                            <th>Izin</th>
                            <th>Sakit</th>
                            <th>Alpa</th>
                            <th>Persentase</th>
                            <th>Predikat</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($rows as $row)

                            <tr>
                                <td>{{ $row['no'] }}</td>
                                <td>{{ $row['nis'] }}</td>
                                <td>{{ $row['nama_lengkap'] }}</td>
                                <td>{{ $row['h'] }}</td>
                                <td>{{ $row['i'] }}</td>
                                <td>{{ $row['s'] }}</td>
                                <td>{{ $row['a'] }}</td>
                                <td>{{ $row['persentase'] }}%</td>
                                <td>
                                    <span class="predikat">
                                        {{ $row['predikat'] }}
                                    </span>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <!-- TOMBOL PDF -->
            <div class="button-group" style="margin-top:20px;">

                <a
                    href="{{ route('rekapitulasi.pdf', request()->query()) }}"
                    class="btn btn-pdf"
                    target="_blank"
                >
                    Cetak PDF
                </a>

            </div>

        @else

            <div class="empty-state">

                <div class="empty-icon">📋</div>

                <strong>Belum Ada Data Rekapitulasi</strong>

                <p>
                    Belum ada data rekapitulasi kehadiran untuk pilihan tersebut.
                </p>

            </div>

        @endif

    </div>

</div>

@endsection