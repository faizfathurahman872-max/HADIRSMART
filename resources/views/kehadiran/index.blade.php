
@extends('layouts.presensia')

@section('page-title', 'Absensi Siswa')

@section('content')

<style>
    .absensi-header {
        margin-bottom: 25px;
    }

    .absensi-header h2 {
        color: #991b1b;
        margin-bottom: 6px;
    }

    .absensi-header p {
        color: #64748b;
    }

    .absensi-card {
        background: white;
        padding: 24px;
        border-radius: 14px 5px 14px 5px;
        border: 1px solid #e5e7eb;
        box-shadow: 5px 5px 0 rgba(252,165,165,.45);
        margin-bottom: 22px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        align-items: end;
    }

    .filter-grid label,
    .field-label {
        display: block;
        color: #334155;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .filter-grid select,
    .filter-grid input,
    .status-select,
    .keterangan-input {
        width: 100%;
        padding: 11px;
        border: 1px solid #d1d5db;
        border-radius: 10px 3px 10px 3px;
        background: #ffffff;
    }

    .filter-grid button,
    .btn-absensi {
        padding: 11px 18px;
        border: none;
        border-radius: 8px;
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        color: white;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .btn-reset {
        background: #e2e8f0;
        color: #334155;
        padding: 11px 18px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-block;
    }

    .absensi-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .absensi-table th {
        background: linear-gradient(180deg, #27272A, #18181B);
        color: white;
        padding: 14px;
        text-align: left;
    }

    .absensi-table td {
        padding: 13px;
        border-bottom: 1px solid #e5e7eb;
        color: #334155;
    }

    .absensi-table tbody tr:hover {
        background: #fef2f2;
    }

    .table-scroll {
        overflow-x: auto;
    }

    .btn-simpan {
        margin-top: 20px;
        background: linear-gradient(135deg, #27272A, #DC2626);
        color: white;
        border: none;
        border-radius: 9px;
        padding: 13px 22px;
        font-weight: 700;
        cursor: pointer;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 13px;
        border-radius: 9px;
        margin-bottom: 18px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 13px;
        border-radius: 9px;
        margin-bottom: 18px;
    }

    @media(max-width: 650px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="absensi-header">
    <h2>Absensi Siswa</h2>
    <p>Kelola dan catat kehadiran siswa setiap hari.</p>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert-error">
        {{ $errors->first() }}
    </div>
@endif

<div class="absensi-card">
    <h3 style="color:#172554; margin-bottom:20px;">
        Pilih Kelas dan Tanggal
    </h3>

    <form method="GET" action="{{ route('kehadiran.index') }}">
        <div class="filter-grid">

            <div>
                <label>Kelas</label>
                <select name="kelas_id" required>
                    <option value="">Pilih Kelas</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}"
                            {{ $selectedKelasId == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Tanggal Absensi</label>
                <input type="date" name="tanggal"
                    value="{{ $tanggal }}" required>
            </div>

        </div>

        <div style="display:flex; gap:10px; margin-top:18px;">
            <button type="submit">Tampilkan Siswa</button>

            <a href="{{ route('kehadiran.index') }}"
               class="btn-reset">Reset</a>
        </div>
    </form>
</div>

<div class="absensi-card">
    <h3 style="color:#172554; margin-bottom:20px;">
        Daftar Kehadiran Siswa
    </h3>

    @if($siswaList->count() > 0)

        <form method="POST" action="{{ route('kehadiran.store') }}">
            @csrf

            <input type="hidden" name="kelas_id"
                   value="{{ $selectedKelasId }}">

            <input type="hidden" name="tanggal"
                   value="{{ $tanggal }}">

            <div class="table-scroll">
                <table class="absensi-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Status Kehadiran</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($siswaList as $siswa)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $siswa->nis }}</td>

                                <td>{{ $siswa->nama_lengkap }}</td>

                                <td>
                                    <select
                                        name="statuses[{{ $siswa->id }}]"
                                        class="status-select"
                                        required>

                                        <option value="H"
                                            {{ old('statuses.'.$siswa->id, data_get($existingMap, $siswa->id.'.status')) == 'H' ? 'selected' : '' }}>
                                            Hadir
                                        </option>

                                        <option value="I"
                                            {{ old('statuses.'.$siswa->id, data_get($existingMap, $siswa->id.'.status')) == 'I' ? 'selected' : '' }}>
                                            Izin
                                        </option>

                                        <option value="S"
                                            {{ old('statuses.'.$siswa->id, data_get($existingMap, $siswa->id.'.status')) == 'S' ? 'selected' : '' }}>
                                            Sakit
                                        </option>

                                        <option value="A"
                                            {{ old('statuses.'.$siswa->id, data_get($existingMap, $siswa->id.'.status')) == 'A' ? 'selected' : '' }}>
                                            Alpa
                                        </option>
                                    </select>
                                </td>

                                <td>
                                    <input
                                        type="text"
                                        name="keterangan[{{ $siswa->id }}]"
                                        class="keterangan-input"
                                        placeholder="Keterangan..."
                                        value="{{ old('keterangan.'.$siswa->id, data_get($existingMap, $siswa->id.'.keterangan')) }}">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <button type="submit" class="btn-simpan">
                Simpan Absensi
            </button>
        </form>

    @else
        <div style="text-align:center; padding:35px; color:#64748b;">
            <h3 style="color:#172554; margin-bottom:8px;">
                Belum Ada Data Siswa
            </h3>
            <p>Silakan pilih kelas dan tanggal untuk menampilkan daftar siswa.</p>
        </div>
    @endif
</div>

@endsection