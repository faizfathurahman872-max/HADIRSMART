@extends('layouts.app')
@section('title', 'Edit Mahasiswa')
@section('content')
<h3 class="page-title">Form Edit Mahasiswa</h3>
<div class="card">
<div class="card-body">
<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}"
method="POST">
@csrf
@method('PUT')
<!-- NIM -->
<div class="mb-3">
<label class="form-label">NIM</label>
<input type="text" name="nim" class="form-control"

placeholder="Masukkan NIM"

value="{{ old('nim', $mahasiswa->nim) }}">

@error('nim')
<div class="text-danger small">{{ $message }}</div>
@enderror
</div>
<!-- Nama Mahasiswa -->
<div class="mb-3">
<label class="form-label">Nama Mahasiswa</label>
<input type="text" id="nama" name="nama"

class="form-control"

placeholder="Masukkan nama mahasiswa"
value="{{ old('nama', $mahasiswa->nama) }}">

@error('nama')
<div class="text-danger small">{{ $message }}</div>
@enderror
</div>
<!-- Pratinjau Nama -->
<div class="mb-3">
<label class="form-label">Pratinjau Nama:</label>

<strong id="previewNama">

{{ old('nama', $mahasiswa->nama) ?: '-' }}
</strong>
</div>
<!-- Jenis Kelamin -->
<div class="mb-3">
<label class="form-label">Jenis Kelamin</label>
<select name="jenis_kelamin" class="form-select">
<option value="">Pilih jenis kelamin</option>

<option value="Laki-laki"

{{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
Laki-laki
</option>

<option value="Perempuan"

{{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>

Perempuan
</option>
</select>

@error('jenis_kelamin')

<div class="text-danger small">{{ $message }}</div>
@enderror
</div>
<!-- Program Studi -->
<div class="mb-3">
<label class="form-label">Program Studi</label>
<select name="program_studi_id" class="form-select">
<option value="">Pilih Program Studi</option>
@foreach ($programStudi as $prodi)
<option value="{{ $prodi->id }}"
{{ old('program_studi_id', $mahasiswa->program_studi_id) == $prodi->id ? 'selected' :
'' }}>
{{ $prodi->nama_prodi }}
</option>
@endforeach
</select>

@error('program_studi_id')

<div class="text-danger small">{{ $message }}</div>
@enderror
</div>
<!-- Email -->
<div class="mb-3">
    <label class="form-label">Email</label>

<input type="email" name="email" class="form-control"

placeholder="Masukkan email"

value="{{ old('email', $mahasiswa->email) }}">

@error('email')
<div class="text-danger small">{{ $message }}</div>
@enderror
</div>
<!-- Alamat -->
<div class="mb-3">
<label class="form-label">Alamat</label>

<textarea name="alamat" class="form-control" rows="3"

placeholder="Masukkan alamat">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
@error('alamat')
<div class="text-danger small">{{ $message }}</div>
@enderror
</div>
<button type="submit" class="btn btn-primary">
Simpan Perubahan
</button>
<a href="{{ route('mahasiswa.index') }}"
class="btn btn-secondary">
Kembali
</a>
</form>
</div>
</div>
<!-- Script Pratinjau Nama -->
<script>
document.addEventListener('DOMContentLoaded', function () {
const inputNama = document.getElementById('nama');
const previewNama = document.getElementById('previewNama');
inputNama.addEventListener('input', function () {
previewNama.textContent = this.value.trim() || '-';
});
});
</script>
@endsection