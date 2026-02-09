<?php

namespace App\Livewire;

use App\Models\Categories;
use App\Models\MyAmount;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\TransactionUser;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

#[Title('Statistik')]
class Statistik extends Component
{
    use WithPagination;

    public function render()
    {
        // 1. Ambil User yang sedang login
        $user = User::find(Auth::id());

        // 2. Hitung Total Saldo dari Pivot
        $totalSaldo = MyAmount::where('user_id', $user->id)->first();

        // 3. Hitung Total Penggunaan Voucher
        $totalUseVoucher = TransactionUser::where('id_user', Auth::user()->id)->sum('total_amount');

        // 4. Ambil Vouchers dengan Pagination (12 per halaman)
        $vouchers = $user->vouchers()->paginate(12);

        // 5. Ambil 4 Transaksi Terakhir (Hanya milik user ini, urutkan terbaru)
        $transactions = TransactionUser::where('id_user', Auth::id())
            ->latest()
            ->limit(4)
            ->get();

        // 6. Hitung Transaksi Harian (7 hari terakhir)
        $dailyTransactions = [];
        $dailyLabels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $dateLabel = Carbon::now()->subDays($i)->format('d M');

            $amount = TransactionUser::where('id_user', Auth::id())
                ->whereDate('created_at', $date)
                ->sum('total_amount');

            $dailyLabels[] = $dateLabel;
            $dailyTransactions[] = $amount;
        }

        return view('livewire.statistik', [
            'transactions' => $transactions,
            'user'         => $user,
            'vouchers'     => $vouchers,
            'totalSaldo'   => $totalSaldo,
            'totalUseVoucher'   => $totalUseVoucher,
            'dailyLabels' => json_encode($dailyLabels),
            'dailyTransactions' => json_encode($dailyTransactions)
        ]);
    }
}
