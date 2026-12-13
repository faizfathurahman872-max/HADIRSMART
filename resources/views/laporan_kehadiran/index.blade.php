
@extends('layouts.presensia')

@section('page-title', 'Laporan Kehadiran')

@section('content')

<style>
    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .report-header h2 {
        color: #991b1b;
        margin-bottom: 6px;
    }

    .report-header p {
        color: #64748b;
        margin: 0;
    }

    .report-card {
        background: white;
        padding: 24px;
        border-radius: 14px 5px 14px 5px;
        border: 1px solid #e5e7eb;
        box-shadow: 5px 5px 0 rgba(252,165,165,.45);
        margin-bottom: 22px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        align-items: end;
    }

    .filter-grid label {
        display: block;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .filter-grid input,
    .filter-grid select {
        width: 100%;
        padding: 11px;
        border: 1px solid #d1d5db;
        border-radius: 10px 3px 10px 3px;
        outline: none;
    }

    .filter-grid input:focus,
    .filter-grid select:focus {
        border-color: #dc2626;
    }

    .report-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .report-btn {
        display: inline-block;
        padding: 10px 17px;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-indigo {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        color: white;
    }

    .btn-gray {
        background: #e2e8f0;
        color: #334155;
    }

    .btn-red {
        background: #dc2626;
        color: white;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .report-table th {
        background: linear-gradient(180deg, #27272A, #18181B);
        color: white;
        padding: 14px;
        text-align: left;
    }

    .report-table td {
        padding: 13px;
        border-bottom: 1px solid #f5d0e5;
        color: #334155;
    }

    .report-table tbody tr:hover {
        background: #fff7fb;
    }

    .status {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-h { background: #dcfce7; color: #166534; }
    .status-i { background: #dbeafe; color: #1d4ed8; }
    .status-s { background: #fef3c7; color: #92400e; }
    .status-a { background: #fee2e2; color: #991b1b; }

    .table-scroll {
        overflow-x: auto;
    }

    @media(max-width: 700px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="report-header">
    <div>
        <h2>Laporan Kehadiran</h2>
        <p>Kelola dan lihat laporan kehadiran seluruh siswa.</p>
    </div>
</div>

<div class="report-card">
    <h3 style="color:#172554; margin-bottom:20px;">
        Filter Laporan
    </h3>

    <form method="GET" action="{{ route('laporan.kehadiran') }}">
        <div class="filter-grid">

            <div>
                <label>Kelas</label>
                <select name="kelas_id">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}"
                            {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Tanggal Awal</label>
                <input type="date" name="tanggal_awal"
                    value="{{ request('tanggal_awal') }}">
            </div>

            <div>
                <label>Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir"
                    value="{{ request('tanggal_akhir') }}">
            </div>

        </div>

        <div class="report-actions">
            <button type="submit" class="report-btn btn-indigo">
                Tampilkan Laporan
            </button>

            <a href="{{ route('laporan.kehadiran') }}"
               class="report-btn btn-gray">
                Reset
            </a>

            <a href="{{ route('laporan.kehadiran.pdf', request()->query()) }}"
               class="report-btn btn-red">
                Cetak PDF
            </a>
        </div>
    </form>
</div>

<div class="report-card">
    <h3 style="color:#172554; margin-bottom:20px;">
        Data Laporan Kehadiran Siswa
    </h3>

    <div class="table-scroll">
        <table class="report-table">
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
                @forelse($records as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                        </td>

                        <td>{{ $item->siswa->nis ?? '-' }}</td>

                        <td>{{ $item->siswa->nama_lengkap ?? '-' }}</td>

                        <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>

                        <td>
                            @if($item->status == 'H')
                                <span class="status status-h">Hadir</span>
                            @elseif($item->status == 'I')
                                <span class="status status-i">Izin</span>
                            @elseif($item->status == 'S')
                                <span class="status status-s">Sakit</span>
                            @elseif($item->status == 'A')
                                <span class="status status-a">Alpa</span>
                            @else
                                -
                            @endif
                        </td>

                        <td>{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:30px;">
                            Belum ada data kehadiran yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection