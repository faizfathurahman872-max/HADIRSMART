@extends('layouts.presensia')

@section('title', 'Daftar Akun - ABSEN DIGITAL')
@section('page-title', 'Daftar Akun Login')

@section('content')
<div class="page-heading">
    <h1><i class="fas fa-user-lock"></i> Daftar Akun Login</h1>
    <p>Akun pada halaman ini langsung terhubung dengan tabel users pada database.</p>
</div>

<div class="card">
    <h3 class="card-title"><i class="fas fa-user-plus"></i> Tambah Akun Baru</h3>
    <form method="POST" action="{{ route('akun.store') }}">
        @csrf
        <div class="filters">
            <div class="form-group" style="min-width:180px;flex:1;">
                <label>Nama Pengguna</label>
                <input class="form-control" type="text" name="name" value="{{ old('name') }}" maxlength="150" required>
            </div>
            <div class="form-group" style="min-width:180px;flex:1;">
                <label>Email Login</label>
                <input class="form-control" type="email" name="email" value="{{ old('email') }}" maxlength="150" required>
            </div>
            <div class="form-group" style="min-width:150px;flex:1;">
                <label>Peran</label>
                <select class="form-control" name="role" required>
                    <option value="guru" @selected(old('role', 'guru') === 'guru')>Guru</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                </select>
            </div>
        </div>
        <div class="filters">
            <div class="form-group" style="min-width:180px;flex:1;">
                <label>Password</label>
                <input class="form-control" type="password" name="password" minlength="6" required>
            </div>
            <div class="form-group" style="min-width:180px;flex:1;">
                <label>Konfirmasi Password</label>
                <input class="form-control" type="password" name="password_confirmation" minlength="6" required>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-bottom:16px;">
                <i class="fas fa-plus"></i> Tambah Akun
            </button>
        </div>
    </form>
</div>

<div class="card">
    <div class="toolbar">
        <div>
            <h3 class="card-title" style="margin:0;">Akun Terdaftar</h3>
            <p style="color:var(--muted);font-size:11px;margin-top:5px;">
                Total {{ $accounts->count() }} akun
            </p>
        </div>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email Login</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($accounts as $akun)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $akun->name }}</strong></td>
                        <td>{{ $akun->email }}</td>
                        <td>
                            <span class="badge {{ $akun->role === 'admin' ? 'badge-h' : 'badge-i' }}">
                                {{ ucfirst($akun->role) }}
                            </span>
                        </td>
                        <td>
                            @if(auth()->id() === $akun->id)
                                <span class="badge badge-h">Sedang Login</span>
                            @else
                                <span class="badge badge-s">Aktif</span>
                            @endif
                        </td>
                        <td>
                            @if(auth()->id() !== $akun->id)
                                <form method="POST" action="{{ route('akun.destroy', $akun) }}"
                                      onsubmit="return confirm('Hapus akun {{ $akun->email }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            @else
                                <span style="color:var(--muted);font-size:11px;">Akun aktif</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">Belum ada akun login.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
