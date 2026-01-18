<?php

namespace App\Livewire;

use App\Models\TransactionUser;
use App\Models\User;
use App\Models\Vouchers;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;

#[Title('E-voucher')]
class Evoucher extends Component
{
    #[Layout('layouts.app')]

    public function totalVoucher(){
        $totalVoucher = Vouchers::count();
        return $totalVoucher;
    }
    public function totalMember($atribute){
        $totalMember = User::where('role', $atribute)->count();
        return $totalMember;
    }
    // total anggaran vouceher
    public function totalAnggaranVoucher(){
        $totalAnggaran = Vouchers::sum('totalVoucher');
        return($totalAnggaran);
    }

    public function totalPemakaian() {
        $useVoucher = TransactionUser::sum('total_amount');
        return($useVoucher);
    }

    public function render()
    {
        $useAmount = $this->totalPemakaian();
        $anggaran = $this->totalAnggaranVoucher();
        $voucherView = $this->totalVoucher();
        $atribute = 'users';
        $memberTotal = $this->totalMember($atribute);
        $vouchers = Vouchers::get();
        $totalVoucher = $this->totalVoucher();

        return view('livewire.evoucher', compact('voucherView', 'memberTotal', 'vouchers', 'anggaran', 'useAmount', 'totalVoucher'));
    }
}
