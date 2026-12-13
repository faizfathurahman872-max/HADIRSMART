@extends('layouts.app')

@section('title', 'Rekapitulasi Kehadiran - HADIRSMART')
@section('header_title', 'Rekapitulasi & Laporan PDF')
@section('header_subtitle', 'Akumulasi kehadiran bulanan dan unduh laporan resmi PDF')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h3>Rekapitulasi Kehadiran Siswa</h3>
            <p>Periode: <strong>{{ $rekap['periodeLabel'] }}</strong> • Total Pertemuan: <strong>{{ $rekap['totalHari'] }} Hari</strong> • Rata-rata: <strong>{{ $rekap['rataPersentase'] }}%</strong></p>
        </div>
        <form action="{{ route('kehadiran.rekap') }}" method="GET" class="filter-form">
            <select name="kelas_id" class="form-select" onchange="this.form.submit()">
                @foreach($kelasList as $k)
                    <option value="{{ $k->id }}" {{ $selectedKelasId === $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kelas }}
                    </option>
                @endforeach
            </select>
            <input type="month" name="bulan" class="form-control" value="{{ $bulan }}" onchange="this.form.submit()">
            <a href="{{ route('kehadiran.rekap.pdf', ['kelas_id' => $selectedKelasId, 'bulan' => $bulan]) }}" class="btn btn-primary">
                <i class="fa-solid fa-file-pdf"></i> Unduh PDF
            </a>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th width="120">NIS</th>
                    <th>Nama Lengkap Siswa</th>
                    <th width="85" class="text-center">Hadir</th>
                    <th width="85" class="text-center">Izin</th>
                    <th width="85" class="text-center">Sakit</th>
                    <th width="85" class="text-center">Alpa</th>
                    <th width="110" class="text-center">Persentase</th>
                    <th width="140" class="text-center">Predikat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekap['rows'] as $row)
                    <tr>
                        <td>{{ $row['no'] }}</td>
                        <td><strong>{{ $row['nis'] }}</strong></td>
                        <td>{{ $row['nama_lengkap'] }}</td>
                        <td class="text-center"><span class="badge badge-h">{{ $row['h'] }}</span></td>
                        <td class="text-center"><span class="badge badge-i">{{ $row['i'] }}</span></td>
                        <td class="text-center"><span class="badge badge-s">{{ $row['s'] }}</span></td>
                        <td class="text-center"><span class="badge badge-a">{{ $row['a'] }}</span></td>
                        <td class="text-center"><strong>{{ $row['persentase'] }}%</strong></td>
                        <td class="text-center"><span class="badge badge-k">{{ $row['predikat'] }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center" style="color:var(--text-muted);">Belum ada data siswa pada kelas ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
