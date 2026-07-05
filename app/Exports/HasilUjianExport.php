<?php

namespace App\Exports;

use App\Models\PaketUjian;
use App\Models\SesiUjian;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HasilUjianExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(protected PaketUjian $paket) {}

    public function collection()
    {
        return SesiUjian::where('paket_ujian_id', $this->paket->id)
            ->whereIn('status', ['selesai', 'timeout'])
            ->with(['siswa', 'siswa.profileSiswa.kelas'])
            ->orderByDesc('nilai')
            ->get();
    }

    public function headings(): array
    {
        return ['No', 'Rank', 'Nama Siswa', 'NIS', 'Kelas', 'Nilai', 'Benar', 'Salah', 'Status', 'Waktu Selesai'];
    }

    public function map($row): array
    {
        static $no = 0, $rank = 0;
        $no++;
        $rank++;

        return [
            $no,
            $rank,
            $row->siswa->name,
            $row->siswa->profileSiswa->nis ?? '-',
            $row->siswa->profileSiswa->kelas->nama ?? '-',
            number_format($row->nilai, 2),
            $row->total_benar,
            $row->total_salah,
            $row->nilai >= 75 ? 'Lulus' : 'Tidak Lulus',
            $row->waktu_selesai?->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return 'Hasil Ujian';
    }
}
