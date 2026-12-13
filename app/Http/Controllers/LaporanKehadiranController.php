<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Kehadiran;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanKehadiranController extends Controller
{
    public function index(Request $request)
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();

        $query = Kehadiran::with(['siswa', 'kelas']);

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $records = $query->orderBy('tanggal', 'desc')
                         ->orderBy('id', 'desc')
                         ->get();

        return view('laporan_kehadiran.index', compact(
            'kelasList',
            'records'
        ));
    }

    public function cetakPdf(Request $request)
    {
        $request->validate([
            'kelas_id' => 'nullable|exists:kelas,id',
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
        ]);

        $query = Kehadiran::with(['siswa', 'kelas']);

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $records = $query->orderBy('tanggal', 'asc')->get();

        $pdf = Pdf::loadView(
            'laporan_kehadiran.pdf',
            compact('records')
        )->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan-Kehadiran-Siswa.pdf');
    }
}