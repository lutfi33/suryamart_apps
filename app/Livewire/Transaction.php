<?php

namespace App\Livewire;

use App\Models\TransactionUser;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination; // Tambahkan ini agar tabel rapi
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;

#[Title('Transaction')]

class Transaction extends Component
{

    use WithPagination;

    // Filter Properties
    public $search = '';
    public $dateStart;
    public $dateEnd;

    public function mount()
    {
        // Default: 1 bulan terakhir
        $this->dateStart = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->dateEnd   = Carbon::now()->endOfMonth()->format('Y-m-d');
    }

    // Reset pagination saat filter berubah
    public function updated($property)
    {
        if (in_array($property, ['search', 'dateStart', 'dateEnd'])) {
            $this->resetPage();
        }
    }

    // Fungsi untuk Redirect ke Halaman Cetak/Download
    public function printData()
    {
        // Mengirim parameter filter ke route cetak (misal: export PDF/Excel)
        return redirect()->route('transactions.print', [
            'start' => $this->dateStart,
            'end'   => $this->dateEnd,
            'search' => $this->search
        ]);
    }

    public function render()
    {
        $transactions = TransactionUser::query()->with('user') // Eager load relasi user agar hemat query
            // 1. Filter Range Tanggal
            ->whereBetween('created_at', [
                Carbon::parse($this->dateStart)->startOfDay(),
                Carbon::parse($this->dateEnd)->endOfDay()
            ])
            // 2. Filter Pencarian (Nama User atau ID)
            ->when($this->search, function ($query) {
                $query->whereHas('user', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                }); // Asumsi ada kolom trx_id
            })
            ->latest()
            ->paginate(10);


        $query = TransactionUser::query()
            ->whereBetween('created_at', [
                Carbon::parse($this->dateStart)->startOfDay(),
                Carbon::parse($this->dateEnd)->endOfDay()
            ])
            ->when($this->search, function ($q) {
                $q->whereHas('user', function ($sub) {
                    $sub->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            });

        $totalNominal = (clone $query)->sum('total_amount');

        return view('livewire.transaction', [
            'transactions' => $transactions,
            'totalNominal' => $totalNominal
        ]);
    }
}
