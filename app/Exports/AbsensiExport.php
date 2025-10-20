<?php

namespace App\Exports;

use App\Models\Absensi;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AbsensiExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $teacherId;
    protected $month;
    protected $year;

    public function __construct($teacherId, $month, $year)
    {
        $this->teacherId = $teacherId;
        $this->month = $month;
        $this->year = $year;
    }

    /**
    * @return \Illuminate\Database\Eloquent\Builder
    */
    public function query()
    {
        $query = Absensi::query()->with('user')->orderBy('tanggal', 'desc');

        if ($this->teacherId) {
            $query->where('user_id', $this->teacherId);
        }
        if ($this->month) {
            $query->whereMonth('tanggal', $this->month);
        }
        if ($this->year) {
            $query->whereYear('tanggal', $this->year);
        }

        return $query;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Nama Guru',
            'NIP',
            'Tanggal',
            'Jam Masuk',
            'Jam Pulang',
            'Status',
            'Lokasi Masuk',
            'Lokasi Pulang',
        ];
    }

    /**
     * @param Absensi $absensi
     * @return array
     */
    public function map($absensi): array
    {
        return [
            $absensi->user->name,
            $absensi->user->nip,
            $absensi->tanggal,
            $absensi->jam_masuk,
            $absensi->jam_pulang,
            $absensi->status,
            $absensi->lokasi_masuk,
            $absensi->lokasi_pulang,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Make the first row (headers) bold
        $sheet->getStyle('1')->getFont()->setBold(true);

        // Add borders to all cells
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ];
        $sheet->getStyle('A1:' . $sheet->getHighestColumn() . $sheet->getHighestRow())->applyFromArray($styleArray);
    }
}
