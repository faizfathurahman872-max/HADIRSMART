@extends('layouts.presensia')
@section('title', true ? 'Edit Siswa - ABSEN DIGITAL' : 'Tambah Siswa - ABSEN DIGITAL')
@section('page-title', true ? 'Edit Data Siswa' : 'Tambah Data Siswa')
@section('content')
<div class="page-heading"><h1>{{ true ? 'Edit Data Siswa' : 'Tambah Siswa Baru' }}</h1><p>Lengkapi informasi siswa pada formulir berikut.</p></div>
<div class="card"><h3 class="card-title">Formulir Siswa</h3>
<form method="POST" action="{{ true ? route('siswa.update',$siswa->id) : route('siswa.store') }}">
@csrf @if(true) @method('PUT') @endif
<div class="form-group"><label>NIS</label><input class="form-control" name="nis" value="{{ old('nis',$siswa->nis ?? '') }}" required></div>
<div class="form-group"><label>Nama Lengkap</label><input class="form-control" name="nama_lengkap" value="{{ old('nama_lengkap',$siswa->nama_lengkap ?? '') }}" required></div>
<div class="form-group">
    <label>Jenis Kelamin</label>
    <select class="form-control" name="jenis_kelamin" required>
        <option value="">-- Pilih Jenis Kelamin --</option>
        <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'L')>Laki-laki</option>
        <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'P')>Perempuan</option>
    </select>
</div>
<div class="form-group">
    <label>No. HP Wali</label>
    <input type="tel" class="form-control" name="no_hp_wali" value="{{ old('no_hp_wali', $siswa->no_hp_wali ?? '') }}" maxlength="25" placeholder="Contoh: 081234567890">
</div>
<div class="form-group"><label>Kelas</label><select class="form-control" name="kelas_id" required><option value="">-- Pilih Kelas --</option>@foreach($kelasList as $kelas)<option value="{{ $kelas->id }}" @selected(old('kelas_id',$siswa->kelas_id ?? '')==$kelas->id)>{{ $kelas->nama_kelas }}</option>@endforeach</select></div>
<div class="actions"><button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button><a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a></div>
</form></div>
@endsection