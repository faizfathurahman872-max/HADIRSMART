
@extends('layouts.presensia')

@section('title', 'Data Kelas - ABSEN DIGITAL')
@section('page-title', 'Data Kelas')

@section('content')

<div class="page-heading">
    <h1><i class="fas fa-school"></i> Data Kelas</h1>
    <p>Kelola data kelas dan wali kelas.</p>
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
<div class="grid grid-2" style="margin-bottom:22px;">

    <div class="card">
        <div style="display:flex;align-items:center;gap:15px;">
            <div style="background:#E0E7FF;color:#3730A3;
                width:50px;height:50px;border-radius:12px;
                display:flex;align-items:center;
                justify-content:center;font-size:22px;">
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
                width:50px;height:50px;border-radius:12px;
                display:flex;align-items:center;
                justify-content:center;font-size:22px;">
                <i class="fas fa-user-graduate"></i>
            </div>

            <div>
                <div style="color:#64748B;font-size:13px;">Total Siswa</div>
                <h2 style="margin:4px 0;color:#172554;">
                    {{ $kelasList->sum('siswa_count') }}
                </h2>
            </div>
        </div>
    </div>

</div>

{{-- Daftar Kelas --}}
<div class="card">

    <div class="toolbar">
        <div>
            <h3 class="card-title" style="margin:0;">
                <i class="fas fa-list"></i> Daftar Kelas
            </h3>

            <p style="font-size:13px;color:#64748B;margin-top:5px;">
                Daftar kelas dan wali kelas yang terdaftar.
            </p>
        </div>

        <a href="{{ route('kelas.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Kelas
        </a>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Wali Kelas</th>
                    <th>Jumlah Siswa</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kelasList as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $item->nama_kelas }}</strong>
                        </td>

                        <td>{{ $item->wali_kelas ?? '-' }}</td>

                        <td>
                            <span class="badge badge-h">
                                <i class="fas fa-users"></i>
                                {{ $item->siswa_count }} Siswa
                            </span>
                        </td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('kelas.edit', $item->id) }}"
                                   class="btn btn-warning">
                                    <i class="fas fa-pen"></i> Edit
                                </a>

                                <form action="{{ route('kelas.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">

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
                        <td colspan="5" class="empty">
                            <i class="fas fa-folder-open"
                               style="font-size:35px;color:#94A3B8;"></i>

                            <p style="margin:10px 0;">
                                Belum ada data kelas.
                            </p>

                            <a href="{{ route('kelas.create') }}"
                               class="btn btn-primary">
                                <i class="fas fa-plus"></i> Tambah Kelas
                            </a>
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection