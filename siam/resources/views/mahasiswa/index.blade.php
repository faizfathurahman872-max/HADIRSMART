@extends('layouts.app')
@section('title', 'Data Mahasiswa')
@section('content')
<h3 class="page-title">Data Mahasiswa</h3>
<p>Halaman ini digunakan untuk mengelola data mahasiswa.</p>
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show">
{{ session('success') }}
<button type="button" class="btn-close"
data-bs-dismiss="alert"></button>
</div>
@endif
<a href="/mahasiswa/tambah" class="btn btn-primary mb-3">
+ Tambah Mahasiswa
</a>
<!-- Form Searching dan Filtering -->
<div class="card mb-3">
<div class="card-body">
<form action="{{ route('mahasiswa.index') }}" method="GET">
<div class="row g-2">
<div class="col-md-5">
<input type="text" name="search"
class="form-control"
placeholder="Cari NIM atau Nama Mahasiswa..."
value="{{ request('search') }}">
</div>
<div class="col-md-4">
<select name="program_studi_id"
class="form-select">
<option value="">Semua Program Studi</option>
@foreach ($programStudi as $prodi)
<option value="{{ $prodi->id }}"
{{ request('program_studi_id') == $prodi->id
? 'selected' : '' }}>
{{ $prodi->nama_prodi }}
</option>
@endforeach
</select>
</div>
<div class="col-md-3">
<button type="submit" class="btn btn-primary">
Cari / Filter
</button>
<a href="{{ route('mahasiswa.index') }}"
class="btn btn-secondary">
Reset
</a>
</div>
</div>
</form>
</div>
</div>
<!-- Tabel Data Mahasiswa -->
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead class="table-primary">
<tr>
<th width="5%">No</th>
<th>NIM</th>
<th>Nama Mahasiswa</th>
<th>Program Studi</th>
<th width="20%">Aksi</th>
</tr>
</thead>
<tbody>
@forelse ($mahasiswa as $mhs)
<tr>
<td>
{{ $mahasiswa->firstItem() + $loop->index }}
</td>
<td>{{ $mhs->nim }}</td>
<td>{{ $mhs->nama }}</td>
<td>
{{ $mhs->programStudi->nama_prodi ?? '-' }}
</td>
<td>
<a href="{{ route('mahasiswa.edit', $mhs->id) }}"
class="btn btn-warning btn-sm">
Edit
</a>
<form action="{{ route('mahasiswa.destroy', $mhs->id) }}"
method="POST"
style="display: inline;"
onsubmit="return confirm(

'Apakah Anda yakin ingin menghapus data mahasiswa ini?'
)">
@csrf

@method('DELETE')
<button type="submit"
class="btn btn-danger btn-sm">
Hapus
</button>
</form>
</td>
</tr>
@empty
<tr>
    <td colspan="5" class="text-center">
Data mahasiswa tidak ditemukan.
</td>
</tr>
@endforelse
</tbody>
</table>
</div>
<!-- Informasi data dan Pagination -->
<div class="d-flex justify-content-between
align-items-center mt-3">
<small class="text-muted">
Menampilkan {{ $mahasiswa->firstItem() ?? 0 }}
sampai {{ $mahasiswa->lastItem() ?? 0 }}
dari {{ $mahasiswa->total() }} data mahasiswa.
</small>
{{ $mahasiswa->links('pagination::bootstrap-5') }}
</div>
</div>
</div>
@endsection