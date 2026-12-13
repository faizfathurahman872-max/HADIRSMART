
@extends('layouts.presensia')

@section('title', 'Tambah Kelas - ABSEN DIGITAL')
@section('page-title', 'Tambah Kelas')

@section('content')

<div class="page-heading">
    <h1><i class="fas fa-plus-circle"></i> Tambah Kelas</h1>
    <p>Tambahkan data kelas baru ke sistem ABSEN DIGITAL.</p>
</div>

<div class="card" style="max-width:750px;">

    <h3 class="card-title">Formulir Data Kelas</h3>

    <form action="{{ route('kelas.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Kelas</label>
            <input
                type="text"
                name="nama_kelas"
                class="form-control"
                placeholder="Contoh: X IPA 1"
                value="{{ old('nama_kelas') }}"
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
                placeholder="Masukkan nama wali kelas"
                value="{{ old('wali_kelas') }}"
                required
            >
            @error('wali_kelas')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div class="actions" style="margin-top:25px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Kelas
            </button>

            <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

    </form>
</div>

@endsection