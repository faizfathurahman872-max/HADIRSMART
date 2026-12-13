
@extends('layouts.presensia')

@section('title', 'Data Siswa - ABSEN DIGITAL')
@section('page-title', 'Data Siswa')

@section('content')

<div class="page-heading">
    <h1><i class="fas fa-users"></i> Data Siswa</h1>
    <p>Kelola informasi siswa yang terdaftar dalam sistem ABSEN DIGITAL.</p>
</div>

{{-- Notifikasi --}}
@if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        {{ session('error') }}
    </div>
@endif

{{-- Ringkasan --}}
<div class="grid grid-3" style="margin-bottom:22px;">

    <div class="card">
        <div style="display:flex;align-items:center;gap:15px;">
            <div style="background:#E0E7FF;color:#3730A3;
                        width:48px;height:48px;border-radius:12px;
                        display:flex;align-items:center;
                        justify-content:center;font-size:21px;">
                <i class="fas fa-users"></i>
            </div>

            <div>
                <div style="color:#64748B;font-size:13px;">Total Siswa</div>
                <h2 style="margin:4px 0;color:#172554;">
                    {{ $siswaList->count() }}
                </h2>
            </div>
        </div>
    </div>

    <div class="card">
        <div style="display:flex;align-items:center;gap:15px;">
            <div style="background:#DBEAFE;color:#1D4ED8;
                        width:48px;height:48px;border-radius:12px;
                        display:flex;align-items:center;
                        justify-content:center;font-size:21px;">
                <i class="fas fa-school"></i>
            </div>

            <div>
                <div style="color:#64748B;font-size:13px;">Total Kelas</div>
                <h2 style="margin:4px 0;color:#172554;">
                    {{ $kelasList->count() }}
                </h2>
            </div>
        </div>
    </div>

    <div class="card">
        <div style="display:flex;align-items:center;gap:15px;">
            <div style="background:#F3E8FF;color:#7E22CE;
                        width:48px;height:48px;border-radius:12px;
                        display:flex;align-items:center;
                        justify-content:center;font-size:21px;">
                <i class="fas fa-user-check"></i>
            </div>

            <div>
                <div style="color:#64748B;font-size:13px;">Hasil Pencarian</div>
                <h2 style="margin:4px 0;color:#172554;">
                    {{ $siswaList->count() }}
                </h2>
            </div>
        </div>
    </div>

</div>

{{-- Filter dan Pencarian --}}
<div class="card">

    <h3 class="card-title">
        <i class="fas fa-filter"></i> Filter Data Siswa
    </h3>

    <form action="{{ route('siswa.index') }}" method="GET"
          class="filters">

        <div class="form-group" style="min-width:220px;">
            <label>Nama atau NIS Siswa</label>

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari nama atau NIS..."
                value="{{ $search }}"
            >
        </div>

        <div class="form-group" style="min-width:200px;">
            <label>Pilih Kelas</label>

            <select name="kelas_id" class="form-control">
                <option value="">Semua Kelas</option>

                @foreach($kelasList as $kelas)
                    <option value="{{ $kelas->id }}"
                        @selected($kelasId == $kelas->id)>
                        {{ $kelas->nama_kelas }}
                    </option>
                @endforeach

            </select>
        </div>

        <button type="submit" class="btn btn-primary"
                style="margin-bottom:16px;">
            <i class="fas fa-search"></i> Cari
        </button>

        <a href="{{ route('siswa.index') }}"
           class="btn btn-secondary"
           style="margin-bottom:16px;">
            <i class="fas fa-rotate-left"></i> Reset
        </a>

    </form>

</div>

{{-- Tabel Data Siswa --}}
<div class="card">

    <div class="toolbar">

        <div>
            <h3 class="card-title" style="margin:0;">
                Daftar Siswa
            </h3>

            <p style="color:#64748B;font-size:13px;margin-top:5px;">
                Informasi lengkap siswa yang terdaftar.
            </p>
        </div>

        <a href="{{ route('siswa.create') }}"
           class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Siswa
        </a>

    </div>

    <div class="table-responsive">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama Lengkap</th>
                    <th>Kelas</th>
                    <th>Jenis Kelamin</th>
                    <th>No. HP Wali</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($siswaList as $siswa)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $siswa->nis }}</strong>
                        </td>

                        <td>
                            {{ $siswa->nama_lengkap }}
                        </td>

                        <td>
                            <span class="badge badge-h">
                                {{ $siswa->kelas->nama_kelas ?? '-' }}
                            </span>
                        </td>

                        <td>
                            @if($siswa->jenis_kelamin == 'L')
                                Laki-laki
                            @elseif($siswa->jenis_kelamin == 'P')
                                Perempuan
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            {{ $siswa->no_hp_wali ?? '-' }}
                        </td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('siswa.edit', $siswa->id) }}"
                                   class="btn btn-warning">
                                    <i class="fas fa-pen"></i> Edit
                                </a>

                                <form
                                    action="{{ route('siswa.destroy', $siswa->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty">
                            <i class="fas fa-folder-open"
                               style="font-size:35px;color:#94A3B8;"></i>

                            <p style="margin-top:10px;">
                                Data siswa belum tersedia.
                            </p>

                            <a href="{{ route('siswa.create') }}"
                               class="btn btn-primary"
                               style="margin-top:10px;">
                                <i class="fas fa-plus"></i> Tambah Siswa
                            </a>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection