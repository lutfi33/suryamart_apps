<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use App\Models\Vouchers;
use App\Livewire\Voucher;
use App\Models\Employee;
use Livewire\Attributes\Title;
use App\Models\TransactionUser;
use Livewire\Attributes\Layout;

#[Title('E-voucher')]
class Evoucher extends Component
{
    #[Layout('layouts.app')]

    public function totalVoucher()
    {
        $totalVoucher = Vouchers::count();
        return $totalVoucher;
    }
    public function totalMember($atribute)
    {
        $totalMember = User::where('role', $atribute)->count();
        return $totalMember;
    }
    // total anggaran vouceher
    public function totalAnggaranVoucher()
    {
        $totalAnggaran = Vouchers::sum('totalVoucher');
        return ($totalAnggaran);
    }

    public function totalPemakaian()
    {
        $useVoucher = TransactionUser::sum('total_amount');
        return ($useVoucher);
    }

    public $totalKaryawan;

    // delete
    public function delete($id)
    {
        try {
            $voucher = Vouchers::find($id);

            if ($voucher) {
                // Hapus data (relasi di database sebaiknya cascade delete)
                // Atau detach user dulu jika perlu: $voucher->users()->detach();
                $voucher->delete();

                session()->flash('success', 'Voucher berhasil dihapus.');
            } else {
                session()->flash('error', 'Voucher tidak ditemukan.');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghapus voucher: ' . $e->getMessage());
        }
    }

    public $percentase;
    public function render()
    {
        $useAmount = $this->totalPemakaian();
        $anggaran = $this->totalAnggaranVoucher();
        $voucherView = $this->totalVoucher();
        $atribute = 'users';
        $memberTotal = $this->totalMember($atribute);
        $vouchers = Vouchers::get();
        $totalVoucher = $this->totalVoucher();
        $this->totalKaryawan = Employee::count();
        if ($anggaran > 0) {
            $aritmatic = ($useAmount / $anggaran) * 100;
            $this->percentase = round($aritmatic);
        } else {
            $this->percentase = 0; // atau null
        }

        return view('livewire.evoucher', compact('voucherView', 'memberTotal', 'vouchers', 'anggaran', 'useAmount', 'totalVoucher'));
    }
}
