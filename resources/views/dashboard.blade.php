
@extends('layouts.presensia')

@section('content')

<style>
    .dashboard {
        width: 100%;
        color: #18181B;
    }

    .welcome {
        margin-bottom: 25px;
    }

    .welcome h2 {
        font-size: 25px;
        margin: 0 0 7px;
        font-weight: 700;
    }

    .welcome p {
        margin: 0;
        color: #71717A;
        font-size: 14px;
    }

    .welcome .date {
        margin-top: 8px;
        font-size: 13px;
        color: #A1A1AA;
    }

    /* Bagian ringkasan dan akses cepat */
    .top-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 22px;
        margin-bottom: 25px;
    }

    .panel {
        background: #FFFFFF;
        border: 1px solid #E4E4E7;
        border-radius: 14px;
        padding: 24px;
        min-width: 0;
    }

    .panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 30px;
    }

    .panel-heading h3 {
        font-size: 20px;
        margin: 0;
        font-weight: 700;
    }

    .panel-heading span {
        color: #A1A1AA;
        font-size: 13px;
    }

    /* Ringkasan kehadiran */
    .attendance-item {
        margin-bottom: 22px;
    }

    .attendance-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        font-size: 15px;
    }

    .attendance-info strong {
        color: #18181B;
        font-size: 15px;
    }

    .progress-track {
        width: 100%;
        height: 13px;
        background: #E4E4E7;
        border-radius: 20px;
        overflow: hidden;
    }

    .progress-bar {
        height: 100%;
        background: #DC2626;
        border-radius: 20px;
        transition: width 0.3s ease;
    }

    .attendance-note {
        color: #71717A;
        font-size: 12px;
        margin-top: 5px;
    }

    /* Akses cepat */
    .quick-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .quick-card {
        min-height: 155px;
        padding: 22px;
        background: #FAFAFA;
        border: 1px solid #E4E4E7;
        border-radius: 16px;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        justify-content: center;
        transition: 0.2s ease;
    }

    .quick-card:hover {
        border-color: #DC2626;
        background: #FFFFFF;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.06);
    }

    .quick-icon {
        font-size: 32px;
        margin-bottom: 17px;
    }

    .quick-card h4 {
        color: #18181B;
        font-size: 18px;
        margin: 0 0 8px;
        font-weight: 700;
    }

    .quick-card p {
        color: #71717A;
        font-size: 14px;
        margin: 0;
    }

    /* Aktivitas terbaru */
    .activity-panel {
        background: #FFFFFF;
        border: 1px solid #E4E4E7;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 25px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .activity-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .activity-table th {
        background: #F4F4F5;
        color: #52525B;
        font-size: 14px;
        font-weight: 700;
        padding: 15px;
        text-align: left;
    }

    .activity-table td {
        padding: 15px;
        border-bottom: 1px solid #E4E4E7;
        font-size: 14px;
        color: #3F3F46;
    }

    .activity-table tbody tr:hover {
        background: #FAFAFA;
    }

    .status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-H {
        color: #166534;
        background: #DCFCE7;
    }

    .status-I {
        color: #92400E;
        background: #FEF3C7;
    }

    .status-S {
        color: #1D4ED8;
        background: #DBEAFE;
    }

    .status-A {
        color: #B91C1C;
        background: #FEE2E2;
    }

    .empty-data {
        text-align: center;
        color: #A1A1AA !important;
        padding: 30px !important;
    }

    .dashboard-footer {
        padding: 18px 20px;
        border-radius: 12px;
        background: #F4F4F5;
        border-left: 4px solid #DC2626;
    }

    .dashboard-footer h4 {
        margin: 0 0 7px;
        font-size: 15px;
    }

    .dashboard-footer p {
        margin: 0;
        font-size: 13px;
        color: #71717A;
        line-height: 1.6;
    }

    /* Tampilan tablet dan HP */
    @media(max-width: 900px) {
        .top-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 500px) {
        .panel,
        .activity-panel {
            padding: 17px;
        }

        .panel-heading h3 {
            font-size: 17px;
        }

        .quick-grid {
            gap: 12px;
        }

        .quick-card {
            min-height: 140px;
            padding: 15px;
        }

        .quick-card h4 {
            font-size: 16px;
        }

        .quick-card p {
            font-size: 12px;
        }

        .welcome h2 {
            font-size: 21px;
        }
    }
</style>

<div class="dashboard">

    <!-- BAGIAN SAMBUTAN -->
    <div class="welcome">
        <h2>Dashboard HADIRSMART</h2>

        <p>
            Selamat datang di Sistem Informasi Kehadiran Siswa.
        </p>

        <div class="date">
            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <!-- RINGKASAN DAN AKSES CEPAT -->
    <div class="top-grid">

        <!-- RINGKASAN KEHADIRAN -->
        <div class="panel">

            <div class="panel-heading">
                <h3>Ringkasan Kehadiran</h3>
                <span>Hari ini</span>
            </div>

            @php
                $hadir = (int) ($hadirCount ?? 0);
                $izin = (int) ($izinCount ?? 0);
                $sakit = (int) ($sakitCount ?? 0);
                $alpa = (int) ($alpaCount ?? 0);

                $total = max(
                    $hadir + $izin + $sakit + $alpa,
                    1
                );

                $persenHadir = round(($hadir / $total) * 100);
                $persenIzin = round(($izin / $total) * 100);
                $persenSakit = round(($sakit / $total) * 100);
                $persenAlpa = round(($alpa / $total) * 100);
            @endphp

            <!-- HADIR -->
            <div class="attendance-item">
                <div class="attendance-info">
                    <span>Hadir</span>
                    <strong>{{ $hadir }}</strong>
                </div>

                <div class="progress-track">
                    <div class="progress-bar"
                         style="width: {{ $persenHadir }}%;">
                    </div>
                </div>

                <div class="attendance-note">
                    {{ $persenHadir }}% dari seluruh data tercatat
                </div>
            </div>

            <!-- IZIN -->
            <div class="attendance-item">
                <div class="attendance-info">
                    <span>Izin</span>
                    <strong>{{ $izin }}</strong>
                </div>

                <div class="progress-track">
                    <div class="progress-bar"
                         style="width: {{ $persenIzin }}%;">
                    </div>
                </div>

                <div class="attendance-note">
                    {{ $persenIzin }}% dari seluruh data tercatat
                </div>
            </div>

            <!-- SAKIT -->
            <div class="attendance-item">
                <div class="attendance-info">
                    <span>Sakit</span>
                    <strong>{{ $sakit }}</strong>
                </div>

                <div class="progress-track">
                    <div class="progress-bar"
                         style="width: {{ $persenSakit }}%;">
                    </div>
                </div>

                <div class="attendance-note">
                    {{ $persenSakit }}% dari seluruh data tercatat
                </div>
            </div>

            <!-- ALPA -->
            <div class="attendance-item" style="margin-bottom:0;">
                <div class="attendance-info">
                    <span>Alpa</span>
                    <strong>{{ $alpa }}</strong>
                </div>

                <div class="progress-track">
                    <div class="progress-bar"
                         style="width: {{ $persenAlpa }}%;">
                    </div>
                </div>

                <div class="attendance-note">
                    {{ $persenAlpa }}% dari seluruh data tercatat
                </div>
            </div>

        </div>

        <!-- AKSES CEPAT -->
        <div class="panel">

            <div class="panel-heading">
                <h3>Akses Cepat</h3>
                <span>Menu utama</span>
            </div>

            <div class="quick-grid">

                <a href="{{ route('siswa.index') }}"
                   class="quick-card">
                    <div class="quick-icon">👨‍🎓</div>
                    <h4>Data Siswa</h4>
                    <p>Kelola siswa</p>
                </a>

                <a href="{{ route('kelas.index') }}"
                   class="quick-card">
                    <div class="quick-icon">🏫</div>
                    <h4>Data Kelas</h4>
                    <p>Kelola kelas</p>
                </a>

                <a href="{{ route('kehadiran.index') }}"
                   class="quick-card">
                    <div class="quick-icon">📋</div>
                    <h4>Absensi</h4>
                    <p>Catat kehadiran</p>
                </a>

                <a href="{{ route('rekapitulasi.index') }}"
                   class="quick-card">
                    <div class="quick-icon">📊</div>
                    <h4>Rekapitulasi</h4>
                    <p>Lihat rekap siswa</p>
                </a>

            </div>
        </div>

    </div>

    <!-- AKTIVITAS KEHADIRAN TERBARU -->
    <div class="activity-panel">

        <div class="panel-heading">
            <h3>Aktivitas Kehadiran Terbaru</h3>
            <span>Data terbaru</span>
        </div>

        <div class="table-wrapper">

            <table class="activity-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse(($recentKehadiran ?? []) as $index => $item)

                        @php
                            $status = $item->status ?? '';

                            $statusNama = [
                                'H' => 'Hadir',
                                'I' => 'Izin',
                                'S' => 'Sakit',
                                'A' => 'Alpa',
                            ];
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ optional($item->siswa)->nama_lengkap ?? '-' }}
                            </td>

                            <td>
                                {{ optional($item->kelas)->nama_kelas ?? '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal
                                    ? \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="status status-{{ $status }}">
                                    {{ $statusNama[$status] ?? '-' }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-data">
                                Belum ada aktivitas kehadiran.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    <!-- INFORMASI BAWAH -->
    <div class="dashboard-footer">
        <h4>HADIRSMART</h4>

        <p>
            Sistem Informasi Kehadiran Siswa untuk membantu
            pengelolaan data siswa, data kelas, pencatatan absensi,
            rekapitulasi, dan laporan kehadiran secara lebih mudah.
        </p>
    </div>

</div>

@endsection