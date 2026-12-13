
@extends('layouts.presensia')

@section('title', 'Edit Kelas - ABSEN DIGITAL')
@section('page-title', 'Edit Kelas')

@section('content')

<div class="page-heading">
    <h1><i class="fas fa-edit"></i> Edit Data Kelas</h1>
    <p>Perbarui informasi kelas dan wali kelas.</p>
</div>

<div class="card" style="max-width:750px;">

    <h3 class="card-title">Formulir Edit Kelas</h3>

    <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Kelas</label>
            <input
                type="text"
                name="nama_kelas"
                class="form-control"
                value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                required
            >
            @error('nama_kelas')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Nama Wali Kelas</label>
            <input
                type="text"
                name="wali_kelas"
                class="form-control"
                value="{{ old('wali_kelas', $kelas->wali_kelas) }}"
                required
            >
            @error('wali_kelas')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div class="actions" style="margin-top:25px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>

            <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

    </form>
</div>

@endsection