
@extends('layouts.presensia')

@section('content')

<style>
    .akun-page {
        color: #18181B;
    }

    .akun-header {
        margin-bottom: 25px;
    }

    .akun-header h2 {
        font-size: 27px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .akun-header p {
        color: #71717A;
        font-size: 14px;
    }

    .akun-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: white;
        border: 1px solid #E4E4E7;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(0,0,0,.03);
    }

    .stat-card span {
        display: block;
        color: #71717A;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .stat-card strong {
        font-size: 27px;
        font-weight: 800;
    }

    .stat-icon {
        float: right;
        font-size: 24px;
    }

    .akun-card {
        background: white;
        border: 1px solid #E4E4E7;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 24px;
        box-shadow: 0 3px 12px rgba(0,0,0,.03);
    }

    .akun-card h3 {
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .form-group {
        margin-bottom: 17px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #3F3F46;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #E4E4E7;
        border-radius: 9px;
        outline: none;
        font-size: 14px;
        background: #FAFAFA;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #DC2626;
        background: white;
        box-shadow: 0 0 0 3px rgba(220,38,38,.08);
    }

    .btn {
        border: none;
        border-radius: 9px;
        padding: 12px 18px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary {
        background: #DC2626;
        color: white;
    }

    .btn-primary:hover {
        background: #B91C1C;
    }

    .btn-edit {
        background: #27272A;
        color: white;
    }

    .btn-delete {
        background: #FEE2E2;
        color: #B91C1C;
    }

    .btn-edit:hover {
        background: #3F3F46;
    }

    .btn-delete:hover {
        background: #FECACA;
    }

    .alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 14px;
    }

    .alert-success {
        background: #DCFCE7;
        color: #166534;
    }

    .alert-error {
        background: #FEE2E2;
        color: #991B1B;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .akun-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .akun-table th {
        background: #F4F4F5;
        color: #52525B;
        text-align: left;
        padding: 15px 13px;
        font-size: 12px;
        text-transform: uppercase;
    }

    .akun-table td {
        padding: 15px 13px;
        border-bottom: 1px solid #E4E4E7;
        font-size: 13px;
    }

    .akun-table tr:hover {
        background: #FAFAFA;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #FEE2E2;
        color: #B91C1C;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 15px;
    }

    .user-name {
        font-weight: 700;
        color: #18181B;
    }

    .user-email {
        color: #71717A;
        font-size: 12px;
        margin-top: 4px;
    }

    .badge-role {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
    }

    .badge-admin {
        background: #FEE2E2;
        color: #B91C1C;
    }

    .badge-guru {
        background: #E4E4E7;
        color: #3F3F46;
    }

    .action-buttons {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
    }

    details.edit-box {
        margin-top: 9px;
    }

    details.edit-box summary {
        cursor: pointer;
        color: #B91C1C;
        font-weight: 700;
        font-size: 12px;
        margin-bottom: 10px;
    }

    .edit-form {
        background: #FAFAFA;
        border: 1px solid #E4E4E7;
        border-radius: 10px;
        padding: 15px;
        min-width: 240px;
    }

    .empty-state {
        text-align: center;
        padding: 35px 15px;
        color: #71717A;
    }

    @media(max-width: 700px) {
        .akun-stats {
            grid-template-columns: 1fr;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .akun-card {
            padding: 18px;
        }
    }
</style>

<div class="akun-page">

    <div class="akun-header">
        <h2>Manajemen Akun</h2>
        <p>Kelola akun administrator dan guru HADIRSMART.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- STATISTIK -->
    <div class="akun-stats">

        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <span>Total Akun</span>
            <strong>{{ $akun->count() }}</strong>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🛡️</div>
            <span>Administrator</span>
            <strong>{{ $akun->where('role', 'admin')->count() }}</strong>
        </div>

        <div class="stat-card">
            <div class="stat-icon">👨‍🏫</div>
            <span>Akun Guru</span>
            <strong>{{ $akun->where('role', 'operator')->count() }}</strong>
        </div>

    </div>

    <!-- FORM TAMBAH AKUN -->
    <div class="akun-card">

        <h3>＋ Tambah Akun Baru</h3>

        <form action="{{ route('akun.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Alamat Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="contoh@email.com"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Peran Akun</label>
                    <select name="role" required>
                        <option value="">-- Pilih Peran --</option>
                        <option value="admin">Administrator</option>
                        <option value="operator">Guru</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        required
                    >
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                ＋ Tambahkan Akun
            </button>

        </form>

    </div>

    <!-- DAFTAR AKUN -->
    <div class="akun-card">

        <h3>Daftar Akun Pengguna</h3>

        <div class="table-wrap">

            <table class="akun-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pengguna</th>
                        <th>Peran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($akun as $index => $user)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <div class="user-info">
                                    <div class="avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="user-name">
                                            {{ $user->name }}
                                        </div>
                                        <div class="user-email">
                                            {{ $user->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                @if($user->role == 'admin')
                                    <span class="badge-role badge-admin">
                                        ADMIN
                                    </span>
                                @else
                                    <span class="badge-role badge-guru">
                                        GURU
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <details class="edit-box">
                                        <summary>Edit</summary>

                                        <div class="edit-form">

                                            <form action="{{ route('akun.update', $user->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PUT')

                                                <div class="form-group">
                                                    <label>Nama</label>
                                                    <input type="text"
                                                           name="name"
                                                           value="{{ $user->name }}"
                                                           required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Email</label>
                                                    <input type="email"
                                                           name="email"
                                                           value="{{ $user->email }}"
                                                           required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Peran</label>
                                                    <select name="role" required>
                                                        <option value="admin"
                                                            {{ $user->role == 'admin' ? 'selected' : '' }}>
                                                            Administrator
                                                        </option>
                                                        <option value="operator"
                                                            {{ $user->role == 'operator' ? 'selected' : '' }}>
                                                            Guru
                                                        </option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label>Password Baru (Opsional)</label>
                                                    <input type="password"
                                                           name="password"
                                                           placeholder="Kosongkan jika tidak diganti">
                                                </div>

                                                <div class="form-group">
                                                    <label>Konfirmasi Password Baru</label>
                                                    <input type="password"
                                                           name="password_confirmation"
                                                           placeholder="Ulangi password baru">
                                                </div>

                                                <button type="submit"
                                                        class="btn btn-primary">
                                                    Simpan Perubahan
                                                </button>

                                            </form>

                                        </div>
                                    </details>

                                    @if($user->id != auth()->id())
                                        <form action="{{ route('akun.destroy', $user->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <div style="font-size:35px;">👥</div>
                                    <strong>Belum Ada Data Akun</strong>
                                    <p>Silakan tambahkan akun pengguna terlebih dahulu.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection