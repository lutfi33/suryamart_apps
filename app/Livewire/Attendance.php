<?php

namespace App\Livewire;

use App\Models\Attendances;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Attendance extends Component
{
    use WithPagination;

    public $dateStart;
    public $dateEnd;
    public $search = '';

    public function mount()
    {
        // Default: Tanggal 1 bulan ini s/d Hari ini
        $this->dateStart = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->dateEnd = Carbon::now()->format('Y-m-d');
    }

    // Reset pagination saat filter berubah
    public function updated($property)
    {
        if (in_array($property, ['dateStart', 'dateEnd', 'search'])) {
            $this->resetPage();
        }
    }

    public function downloadExcel()
    {
        // return Excel::download(new AttendanceExport($this->dateStart, $this->dateEnd), 'rekap_absensi.xlsx');
    }

    public function printPdf()
    {
        // Get data untuk di-print
        $attendances = Attendances::with('Employee')
            ->whereBetween('date', [$this->dateStart, $this->dateEnd])
            ->when($this->search, function ($q) {
                $q->whereHas('Employee', function ($sub) {
                    $sub->where('name', 'like', '%' . $this->search . '%');
                });
            })
            ->latest('date')
            ->get();

        // Return view untuk print
        return view('exports.attendance-print', [
            'attendances' => $attendances,
            'dateStart' => $this->dateStart,
            'dateEnd' => $this->dateEnd
        ]);
    }

    public function render()
    {
        // Query Utama
        $query = Attendances::with('Employee')
            ->whereBetween('date', [$this->dateStart, $this->dateEnd])
            ->when($this->search, function ($q) {
                $q->whereHas('Employee', function ($sub) {
                    $sub->where('name', 'like', '%' . $this->search . '%');
                });
            });

        // Hitung Total Jam (Summary) dari data yang difilter
        // Note: Asumsi hitungan menit dikonversi ke desimal jam
        $totalMinutes = 0;
        $clonedQuery = clone $query; // Clone agar tidak mengganggu pagination
        $allRecords = $clonedQuery->get();

        foreach ($allRecords as $record) {
            if ($record->check_in && $record->check_out) {
                $start = Carbon::parse($record->check_in);
                $end = Carbon::parse($record->check_out);
                $totalMinutes += $start->diffInMinutes($end);
            }
        }

        // Konversi Menit ke Format Jam:Menit
        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;
        $totalWorkHours = "{$hours} Jam {$minutes} Menit";

        return view('livewire.attendance', [
            'attendances' => $query->latest('date')->paginate(10),
            'totalWorkHours' => $totalWorkHours,
        ]);
    }
}
