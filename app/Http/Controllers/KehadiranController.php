<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class KehadiranController extends Controller
{
    public function dashboard(): View
    {
        $today = Carbon::today()->toDateString();
        $totalSiswa = Siswa::count();
        $totalKelas = Kelas::count();
        $totalAkun = User::count();

        $todayRecords = Kehadiran::whereDate('tanggal', $today)->get();
        $hadirCount = $todayRecords->where('status', 'H')->count();
        $izinCount = $todayRecords->where('status', 'I')->count();
        $sakitCount = $todayRecords->where('status', 'S')->count();
        $alpaCount = $todayRecords->where('status', 'A')->count();
        $totalTercatat = $todayRecords->count();

        $persenHadir = $totalTercatat > 0 ? round(($hadirCount / $totalTercatat) * 100) : 0;

        $kelasStats = Kelas::withCount('siswa')->orderBy('nama_kelas')->get()->map(function ($kelas) use ($today) {
            $recKelas = Kehadiran::where('kelas_id', $kelas->id)->whereDate('tanggal', $today)->get();
            $h = $recKelas->where('status', 'H')->count();
            $pct = $kelas->siswa_count > 0 ? round(($h / $kelas->siswa_count) * 100) : 0;

            return [
                'id' => $kelas->id,
                'nama_kelas' => $kelas->nama_kelas,
                'wali_kelas' => $kelas->wali_kelas,
                'total_siswa' => $kelas->siswa_count,
                'hadir' => $h,
                'tercatat' => $recKelas->count() > 0,
                'persentase' => $pct,
            ];
        });

        $recentKehadiran = Kehadiran::with(['siswa', 'kelas'])
            ->latest('updated_at')
            ->limit(6)
            ->get();

        return view('dashboard', compact(
            'today',
            'totalSiswa',
            'totalKelas',
            'totalAkun',
            'hadirCount',
            'izinCount',
            'sakitCount',
            'alpaCount',
            'totalTercatat',
            'persenHadir',
            'kelasStats',
            'recentKehadiran'
        ));
    }

    public function index(Request $request): View
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $selectedKelasId = $request->query('kelas_id', $kelasList->first()?->id);
        $tanggal = $request->query('tanggal', Carbon::today()->toDateString());

        $siswaList = collect();
        $existingMap = collect();

        if ($selectedKelasId) {
            $siswaList = Siswa::where('kelas_id', $selectedKelasId)->orderBy('nis')->get();
            $existingMap = Kehadiran::where('kelas_id', $selectedKelasId)
                ->whereDate('tanggal', $tanggal)
                ->get()
                ->keyBy('siswa_id');
        }

        return view('kehadiran.index', compact(
            'kelasList',
            'selectedKelasId',
            'tanggal',
            'siswaList',
            'existingMap'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal' => 'required|date',
            'statuses' => 'required|array',
            'statuses.*' => 'required|in:H,I,S,A',
            'keterangan' => 'nullable|array',
            'keterangan.*' => 'nullable|string|max:255',
        ]);

        foreach ($validated['statuses'] as $siswaId => $status) {
            $ket = $validated['keterangan'][$siswaId] ?? null;

            Kehadiran::updateOrCreate(
                [
                    'siswa_id' => $siswaId,
                    'kelas_id' => $validated['kelas_id'],
                    'tanggal' => $validated['tanggal'],
                ],
                [
                    'status' => $status,
                    'keterangan' => $ket,
                ]
            );
        }

        return redirect()
            ->route('kehadiran.index', [
                'kelas_id' => $validated['kelas_id'],
                'tanggal' => $validated['tanggal'],
            ])
            ->with('success', 'Data kehadiran harian berhasil disimpan.');
    }

    private function buildRekapData(?int $kelasId, string $bulan): array
    {
        $kelas = $kelasId ? Kelas::find($kelasId) : Kelas::orderBy('nama_kelas')->first();
        if (!$kelas) {
            return [
                'kelas' => null,
                'bulan' => $bulan,
                'periodeLabel' => $bulan,
                'totalHari' => 0,
                'rataPersentase' => 0,
                'rows' => collect(),
            ];
        }

        [$year, $month] = explode('-', $bulan);
        $periodeLabel = Carbon::createFromDate((int) $year, (int) $month, 1)
            ->locale('id')
            ->translatedFormat('F Y');

        $records = Kehadiran::where('kelas_id', $kelas->id)
            ->whereYear('tanggal', (int) $year)
            ->whereMonth('tanggal', (int) $month)
            ->get();

        $totalHari = $records->groupBy(fn ($r) => $r->tanggal->toDateString())->count();
        $byStudent = $records->groupBy('siswa_id');

        $siswaList = Siswa::where('kelas_id', $kelas->id)->orderBy('nis')->get();

        $rows = $siswaList->values()->map(function ($siswa, $idx) use ($byStudent) {
            $sRecs = $byStudent->get($siswa->id, collect());
            $h = $sRecs->where('status', 'H')->count();
            $i = $sRecs->where('status', 'I')->count();
            $s = $sRecs->where('status', 'S')->count();
            $a = $sRecs->where('status', 'A')->count();
            $total = $h + $i + $s + $a;
            $persen = $total > 0 ? round(($h / $total) * 100) : 0;

            if ($total === 0) {
                $predikat = 'Belum Ada Data';
            } elseif ($persen >= 90) {
                $predikat = 'Sangat Baik';
            } elseif ($persen >= 75) {
                $predikat = 'Baik';
            } elseif ($persen >= 60) {
                $predikat = 'Cukup';
            } else {
                $predikat = 'Perlu Pembinaan';
            }

            return [
                'no' => $idx + 1,
                'nis' => $siswa->nis,
                'nama_lengkap' => $siswa->nama_lengkap,
                'h' => $h,
                'i' => $i,
                's' => $s,
                'a' => $a,
                'persentase' => $persen,
                'predikat' => $predikat,
            ];
        });

        $rataPersentase = $rows->count() > 0 ? round($rows->avg('persentase')) : 0;

        return [
            'kelas' => $kelas,
            'bulan' => $bulan,
            'periodeLabel' => $periodeLabel,
            'totalHari' => $totalHari,
            'rataPersentase' => $rataPersentase,
            'rows' => $rows,
        ];
    }

    public function rekap(Request $request): View
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $selectedKelasId = (int) $request->query('kelas_id', $kelasList->first()?->id ?? 0);
        $bulan = $request->query('bulan', Carbon::now()->format('Y-m'));

        $rekap = $this->buildRekapData($selectedKelasId ?: null, $bulan);

        return view('kehadiran.rekap', compact('kelasList', 'selectedKelasId', 'bulan', 'rekap'));
    }

    public function exportPdf(Request $request): Response
    {
        $kelasId = (int) $request->query('kelas_id', 0);
        $bulan = $request->query('bulan', Carbon::now()->format('Y-m'));

        $rekap = $this->buildRekapData($kelasId ?: null, $bulan);
        $tanggalCetak = Carbon::now()->locale('id')->translatedFormat('d F Y');

        $pdf = Pdf::loadView('kehadiran.pdf', compact('rekap', 'tanggalCetak'))
            ->setPaper('a4', 'portrait');

        $slugKelas = $rekap['kelas'] ? str_replace(' ', '_', $rekap['kelas']->nama_kelas) : 'Semua_Kelas';
        $filename = "Rekap_Kehadiran_{$slugKelas}_{$bulan}.pdf";

        return $pdf->download($filename);
    }
}
