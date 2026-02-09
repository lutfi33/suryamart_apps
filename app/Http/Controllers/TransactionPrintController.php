<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\TransactionUser;
use Illuminate\Support\Facades\Auth;

class TransactionPrintController extends Controller
{
    //
    public function print(Request $request)
    {
        // 1. Susun Query (Sama persis seperti di Livewire)
        $query = TransactionUser::with('user')
            ->whereBetween('created_at', [
                Carbon::parse($request->start)->startOfDay(),
                Carbon::parse($request->end)->endOfDay()
            ]);

        // Filter Pencarian
        if ($request->search) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            })->orWhere('trx_id', 'like', '%' . $request->search . '%');
        }

        // 2. Ambil Data (Get)
        $transactions = $query->latest()->get();

        // 3. HITUNG TOTAL NOMINAL (Ini yang kurang sebelumnya)
        // Kita hitung dari koleksi data yang sudah diambil agar hemat query DB
        $totalNominal = $transactions->sum('total_amount');

        // 4. Kirim ke View
        return view('livewire.reportTransaction', [
            'transactions' => $transactions,
            'totalNominal' => $totalNominal, // <--- Kirim variabel ini
            'start' => $request->start,
            'end' => $request->end
        ]);
    }

    public function printUser(Request $request)
    {
        // 1. Susun Query (Sama persis seperti di Livewire)
        $query = TransactionUser::with('user')->where('id_user', Auth::user()->id)
            ->whereBetween('created_at', [
                Carbon::parse($request->start)->startOfDay(),
                Carbon::parse($request->end)->endOfDay()
            ]);

        // Filter Pencarian
        if ($request->search) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            })->orWhere('trx_id', 'like', '%' . $request->search . '%');
        }

        // 2. Ambil Data (Get)
        $transactions = $query->latest()->get();

        // 3. HITUNG TOTAL NOMINAL (Ini yang kurang sebelumnya)
        // Kita hitung dari koleksi data yang sudah diambil agar hemat query DB
        $totalNominal = $transactions->sum('total_amount');

        // 4. Kirim ke View
        return view('livewire.reportTransaction', [
            'transactions' => $transactions,
            'totalNominal' => $totalNominal, // <--- Kirim variabel ini
            'start' => $request->start,
            'end' => $request->end
        ]);
    }
}
