<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaketUjian;
use App\Models\SesiUjian;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\HasilUjianExport;

class ExportController extends Controller
{
    public function excel(PaketUjian $paket)
    {
        $nama = 'hasil-ujian-' . Str::slug($paket->nama) . '.xlsx';
        return Excel::download(new HasilUjianExport($paket), $nama);
    }

    public function pdf(PaketUjian $paket)
    {
        $paket->load(['mataPelajaran', 'kelas']);

        $semuaSesi = SesiUjian::where('paket_ujian_id', $paket->id)
            ->whereIn('status', ['selesai', 'timeout'])
            ->with(['siswa', 'siswa.profileSiswa.kelas'])
            ->orderByDesc('nilai')
            ->orderBy('waktu_selesai')
            ->get();

        $ranking = $semuaSesi->values()->map(function ($sesi, $index) {
            $sesi->ranking = $index + 1;
            $sesi->lulus   = ($sesi->nilai ?? 0) >= 75;
            return $sesi;
        });

        $totalPeserta = $semuaSesi->count();
        $nilaiList    = $semuaSesi->pluck('nilai')->filter();

        $statistik = [
            'total_peserta'     => $totalPeserta,
            'total_lulus'       => $ranking->where('lulus', true)->count(),
            'total_tidak_lulus' => $ranking->where('lulus', false)->count(),
            'rata_rata'         => $nilaiList->avg() ? round($nilaiList->avg(), 1) : 0,
            'nilai_tertinggi'   => $nilaiList->max() ?? 0,
            'nilai_terendah'    => $nilaiList->min() ?? 0,
            'pct_lulus'         => $totalPeserta > 0
                ? round(($ranking->where('lulus', true)->count() / $totalPeserta) * 100, 1)
                : 0,
        ];

        $pdf = Pdf::loadView('exports.hasil-pdf', compact('paket', 'ranking', 'statistik'))
                  ->setPaper('a4', 'portrait');

        $nama = 'hasil-ujian-' . Str::slug($paket->nama) . '.pdf';
        return $pdf->download($nama);
    }
}
