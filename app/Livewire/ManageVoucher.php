<?php

namespace App\Livewire;

use App\Models\TransactionUser;
use Livewire\Component;
use App\Models\Vouchers;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;

#[Title('Manage Voucher')]
class ManageVoucher extends Component
{
    #[Layout('layouts.app')]
    public $voucherId;
    public $name_voucher, $nominal, $category, $tenggat_voucher;

    // Data untuk tabel bawah
    public $users = [];
    public $transactions = [];

    public function mount($id)
    {
        $voucher = Vouchers::with('toUser')->findOrFail($id);

        $this->voucherId = $voucher->id;
        $this->name_voucher = $voucher->name_voucher;
        $this->nominal = $voucher->nominal;
        $this->category = $voucher->categories;

        // Format untuk input type="date"
        $this->tenggat_voucher = Carbon::parse($voucher->tenggat_voucher)->format('Y-m-d');

        // Load relasi
        $this->users = $voucher->toUser;
        // Asumsi Anda punya relasi transactions di model Voucher
        // Jika tidak, Anda bisa query manual: Transaction::where('voucher_id', $id)->get()
        $transactions = TransactionUser::where('id', $id)->get();
    }

    public function update()
    {
        $this->validate([
            'name_voucher' => 'required',
            'nominal' => 'required|numeric',
            'tenggat_voucher' => 'required|date',
        ]);

        Vouchers::where('id', $this->voucherId)->update([
            'name_voucher' => $this->name_voucher,
            'nominal' => $this->nominal,
            'categories' => $this->category,
            'tenggat_voucher' => $this->tenggat_voucher,
        ]);

        session()->flash('success', 'Informasi voucher berhasil diperbarui.');
    }

    public function endSeason()
    {
        // Logika: Mengubah tanggal tenggat menjadi kemarin (Expired)
        Vouchers::where('id', $this->voucherId)->update([
            'tenggat_voucher' => Carbon::yesterday()
        ]);

        $this->tenggat_voucher = Carbon::yesterday()->format('Y-m-d');
        session()->flash('success', 'Musim voucher telah diakhiri. Status kini Expired.');
    }
    public function render()
    {
        return view('livewire.manage-voucher');
    }
}
