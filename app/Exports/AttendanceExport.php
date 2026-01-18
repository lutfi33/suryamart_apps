<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Attendances;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceExport implements FromCollection
{
    protected $startDate;
    protected $endDate;

    // Menerima parameter tanggal dari Livewire
    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    /**
     * Mengambil data dari database
     */
    public function collection()
    {
        return Attendances::with('user')
            ->whereBetween('date', [$this->startDate, $this->endDate])
            ->orderBy('date', 'desc')
            ->get();
    }

    /**
     * Mengatur data apa saja yang masuk ke kolom Excel
     */
    public function map($attendance): array
    {
        // Hitung durasi
        $start = Carbon::parse($attendance->check_in);
        $end = $attendance->check_out ? Carbon::parse($attendance->check_out) : null;

        $duration = '-';
        if ($end) {
            $diff = $start->diff($end);
            $duration = $diff->h . ' Jam ' . $diff->i . ' Menit';
        }

        return [
            Carbon::parse($attendance->date)->format('d-m-Y'), // Kolom 1
            $attendance->user->name ?? 'User Terhapus',        // Kolom 2
            $attendance->check_in,                             // Kolom 3
            $attendance->check_out ?? '-',                     // Kolom 4
            $duration,                                         // Kolom 5
            $attendance->status,                               // Kolom 6
        ];
    }

    /**
     * Judul Header di Baris 1 Excel
     */
    public function headings(): array
    {
        return [
            'Tanggal',
            'Nama Pegawai',
            'Jam Masuk',
            'Jam Keluar',
            'Durasi Kerja',
            'Status Kehadiran',
        ];
    }

    /**
     * Styling: Membuat Header (Baris 1) menjadi Bold
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
