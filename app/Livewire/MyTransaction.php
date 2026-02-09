<?php

namespace App\Livewire;

use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\TransactionUser;
use Illuminate\Support\Facades\Auth;

class MyTransaction extends Component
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
        return redirect()->route('transactions.printUser', [
            'start' => $this->dateStart,
            'end'   => $this->dateEnd,
            'search' => $this->search
        ]);
    }

    public function render()
    {
        // Build base query dengan filter utama
        $query = TransactionUser::query()
            ->with('user')
            ->where('id_user', Auth::user()->id)
            // 1. Filter Range Tanggal
            ->whereBetween('created_at', [
                Carbon::parse($this->dateStart)->startOfDay(),
                Carbon::parse($this->dateEnd)->endOfDay()
            ])
            // 2. Filter Pencarian (Nama User atau Email)
            ->when($this->search, function ($query) {
                $query->whereHas('user', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            });

        // Gunakan clone query untuk menghitung total
        $totalNominal = (clone $query)->sum('total_amount');

        // Paginate hasil
        $transactions = $query->latest()->paginate(10);

        return view('livewire.my-transaction', [
            'transactions' => $transactions,
            'totalNominal' => $totalNominal
        ]);
    }
}
