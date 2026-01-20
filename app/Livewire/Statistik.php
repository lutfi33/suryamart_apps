<?php

namespace App\Livewire;

use App\Models\Categories;
use App\Models\MyAmount;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\TransactionUser;
use Illuminate\Support\Facades\Auth;

#[Title('Statistik')]
class Statistik extends Component
{
    public function render()
    {
        // 1. Ambil User yang sedang login beserta relasi vouchernya
        // Gunakan Auth::id() agar lebih efisien
        $user = User::with('vouchers')->find(Auth::id());

        // 2. Hitung Total Saldo dari Pivot
        // Kita menjumlahkan kolom 'saldo' yang ada di tabel penghubung (pivot)
        $totalSaldo = MyAmount::where('user_id', $user->id)->first();

        $totalUseVoucher = TransactionUser::where('id_user', Auth::user()->id)->sum('total_amount');

        // 3. Ambil Transaksi (Hanya milik user ini, urutkan terbaru)
        // Asumsi nama kolom di tabel transaksi adalah 'user_id'
        $transactions = TransactionUser::where('id_user', Auth::id())
            ->latest() // Urutkan dari yang terbaru
            ->get();

        $dataMyVoucher = User::with('vouchers')->where('id', Auth::id())->get();

        return view('livewire.statistik', [
            'dataVoucher' => $dataMyVoucher,
            'transactions' => $transactions,
            'user'         => $user,
            'totalSaldo'   => $totalSaldo,
            'totalUseVoucher'   => $totalUseVoucher
        ]);
    }
}
