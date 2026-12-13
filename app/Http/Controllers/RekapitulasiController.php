<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Kehadiran;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class RekapitulasiController extends Controller
{
    /**
     * Menampilkan halaman rekapitulasi
     */
    public function index(Request $request)
    {
        $kelasList = Kelas::orderBy('nama_kelas', 'asc')->get();

        $selectedKelasId = $request->query('kelas_id');
        $bulan = $request->query('bulan', now()->format('Y-m'));

        $rekap = [
            'rows' => [],
            'totalHari' => 0,
            'rataPersentase' => 0,
            'periodeLabel' => '',
            'kelas' => null,
        ];

        // Proses ketika kelas dan bulan sudah dipilih
        if ($selectedKelasId && $request->has('bulan')) {

            $request->validate([
                'kelas_id' => 'required|exists:kelas,id',
                'bulan' => ['required', 'date_format:Y-m'],
            ]);

            $tanggalAwal = Carbon::createFromFormat('Y-m', $bulan)
                ->startOfMonth();

            $tanggalAkhir = $tanggalAwal->copy()->endOfMonth();

            $kelas = Kelas::findOrFail($selectedKelasId);

            // Mengambil data kehadiran sesuai kelas dan bulan
            $records = Kehadiran::where('kelas_id', $kelas->id)
                ->whereBetween('tanggal', [
                    $tanggalAwal->toDateString(),
                    $tanggalAkhir->toDateString()
                ])
                ->get();

            // Menghitung jumlah hari absensi yang tercatat
            $totalHari = $records->pluck('tanggal')
                ->map(function ($tanggal) {
                    return Carbon::parse($tanggal)->format('Y-m-d');
                })
                ->unique()
                ->count();

            // Mengelompokkan data berdasarkan siswa
            $byStudent = $records->groupBy('siswa_id');

            // Mengambil semua siswa pada kelas tersebut
            $siswaList = Siswa::where('kelas_id', $kelas->id)
                ->orderBy('nis', 'asc')
                ->get();

            // Membuat data rekap setiap siswa
            $rows = $siswaList->values()->map(function ($siswa, $index) use ($byStudent, $totalHari) {

                $data = $byStudent->get($siswa->id, collect());

                $hadir = $data->filter(function ($item) {
                    return strtoupper($item->status) === 'H';
                })->count();

                $izin = $data->filter(function ($item) {
                    return strtoupper($item->status) === 'I';
                })->count();

                $sakit = $data->filter(function ($item) {
                    return strtoupper($item->status) === 'S';
                })->count();

                $alpa = $data->filter(function ($item) {
                    return strtoupper($item->status) === 'A';
                })->count();

                $persentase = $totalHari > 0
                    ? round(($hadir / $totalHari) * 100, 1)
                    : 0;

                if ($persentase >= 90) {
                    $predikat = 'Sangat Baik';
                } elseif ($persentase >= 80) {
                    $predikat = 'Baik';
                } elseif ($persentase >= 70) {
                    $predikat = 'Cukup';
                } else {
                    $predikat = 'Kurang';
                }

                return [
                    'no' => $index + 1,
                    'nis' => $siswa->nis,
                    'nama_lengkap' => $siswa->nama_lengkap,
                    'h' => $hadir,
                    'i' => $izin,
                    's' => $sakit,
                    'a' => $alpa,
                    'persentase' => $persentase,
                    'predikat' => $predikat,
                ];
            });

            // Hanya tampilkan hasil jika ada data absensi
            if ($records->isNotEmpty()) {
                $rataPersentase = $rows->avg('persentase') ?? 0;
            } else {
                $rataPersentase = 0;
            }

            $rekap = [
                'rows' => $records->isNotEmpty() ? $rows : [],
                'totalHari' => $totalHari,
                'rataPersentase' => round($rataPersentase, 1),
                'periodeLabel' => $tanggalAwal->translatedFormat('F Y'),
                'kelas' => $kelas,
            ];
        }

        return view('rekapitulasi.index', compact(
            'kelasList',
            'selectedKelasId',
            'bulan',
            'rekap'
        ));
    }

    /**
     * Mencetak laporan rekapitulasi PDF
     */
    public function cetakPdf(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'bulan' => ['required', 'date_format:Y-m'],
        ]);

        $tanggalAwal = Carbon::createFromFormat('Y-m', $request->bulan)
            ->startOfMonth();

        $tanggalAkhir = $tanggalAwal->copy()->endOfMonth();

        $kelas = Kelas::findOrFail($request->kelas_id);

        $records = Kehadiran::where('kelas_id', $kelas->id)
            ->whereBetween('tanggal', [
                $tanggalAwal->toDateString(),
                $tanggalAkhir->toDateString()
            ])
            ->get();

        $totalHari = $records->pluck('tanggal')
            ->map(function ($tanggal) {
                return Carbon::parse($tanggal)->format('Y-m-d');
            })
            ->unique()
            ->count();

        $byStudent = $records->groupBy('siswa_id');

        $siswaList = Siswa::where('kelas_id', $kelas->id)
            ->orderBy('nis', 'asc')
            ->get();

        $rows = $siswaList->values()->map(function ($siswa, $index) use ($byStudent, $totalHari) {

            $data = $byStudent->get($siswa->id, collect());

            $hadir = $data->filter(fn($item) => strtoupper($item->status) === 'H')->count();
            $izin = $data->filter(fn($item) => strtoupper($item->status) === 'I')->count();
            $sakit = $data->filter(fn($item) => strtoupper($item->status) === 'S')->count();
            $alpa = $data->filter(fn($item) => strtoupper($item->status) === 'A')->count();

            $persentase = $totalHari > 0
                ? round(($hadir / $totalHari) * 100, 1)
                : 0;

            if ($persentase >= 90) {
                $predikat = 'Sangat Baik';
            } elseif ($persentase >= 80) {
                $predikat = 'Baik';
            } elseif ($persentase >= 70) {
                $predikat = 'Cukup';
            } else {
                $predikat = 'Kurang';
            }

            return [
                'no' => $index + 1,
                'nis' => $siswa->nis,
                'nama' => $siswa->nama_lengkap,
                'nama_lengkap' => $siswa->nama_lengkap,
                'hadir' => $hadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'alfa' => $alpa,
                'h' => $hadir,
                'i' => $izin,
                's' => $sakit,
                'a' => $alpa,
                'persentase' => $persentase,
                'predikat' => $predikat,
            ];
        });

        $pdf = Pdf::loadView('rekapitulasi.pdf', [
            'kelas' => $kelas,
            'bulan' => $tanggalAwal->month,
            'tahun' => $tanggalAwal->year,
            'periodeLabel' => $tanggalAwal->translatedFormat('F Y'),
            'totalHari' => $totalHari,
            'rows' => $rows,
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('Rekapitulasi-Kehadiran.pdf');
    }
}