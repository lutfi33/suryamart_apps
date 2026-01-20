<?php

namespace App\Livewire;

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use App\Models\MyAmount;
use App\Models\Vouchers;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\TransactionUser;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

#[Title('Penukaran Voucher')]

class Voucher extends Component
{
    // scan
    public $scanInput = '';

    // Fungsi ini dipanggil saat scanner menekan Enter
    public function handleScan()
    {
        // 1. Validasi input kosong
        if (empty($this->scanInput)) {
            return;
        }

        // 2. Cari Member berdasarkan ID Voucher (Sesuaikan nama kolom di DB)
        // Misal kolom di DB adalah 'id_voucher' atau 'card_number'
        $fullId = 2520 . $this->scanInput;
        $member = User::where('id_voucher', $fullId)
            ->with('vouchers') // Eager load relasi voucher
            ->first();

        if ($member) {
            // JIKA KETEMU:
            // Panggil fungsi selectMember yang sudah ada (untuk set data member & buka modal)
            $this->selectMember($member->id);

            // Reset input scan agar siap untuk orang berikutnya
            $this->scanInput = '';

            // Opsional: Kirim notifikasi sukses (jika perlu)
            // session()->flash('success', 'Member ditemukan!');
        } else {
            // JIKA TIDAK KETEMU:
            session()->flash('error', 'ID Kartu tidak terdaftar.');
            $this->scanInput = ''; // Reset input
        }
    }


    public $search = '';
    // public $dataMember = []; // Karena public, ini otomatis bisa diakses di Blade

    // Properti Modal & Transaksi
    public $selectedMember = null;
    public $selectedVoucherId = null;
    public $nominalTukar = '';
    public $showModal = false;
    public $saldo = '';

    // Fungsi selectMember TETAP SAMA
    public function selectMember($id)
    {
        $this->selectedMember = User::with(['userToMyAmount'])->find($id);
        $this->saldo = $this->selectedMember->userToMyAmount->amount ?? 0;
        $this->nominalTukar = '';
        $this->selectedVoucherId = null;
        $this->showModal = true;

        // Opsional: Reset pencarian setelah memilih
        $this->search = '';
    }

    public function processTransaction()
    {
        // 1. Validasi Input
        $this->validate([
            'nominalTukar' => 'required|numeric|min:1000', // Minimal belanja 1000 (sesuaikan)
        ], [
            'nominalTukar.required' => 'Nominal harus diisi.',
            'nominalTukar.min' => 'Minimal transaksi Rp 1.000',
        ]);

        // 2. Ambil Saldo User Saat Ini
        // Asumsi relasi di User model adalah 'userToMyAmount'
        $currentSaldo = $this->selectedMember->userToMyAmount->amount ?? 0;

        // 3. Cek Apakah Saldo Cukup?
        if ($this->nominalTukar > $currentSaldo) {
            $this->addError('nominalTukar', 'Saldo tidak mencukupi untuk transaksi ini.');
            return;
        }

        DB::beginTransaction();
        try {
            // A. Simpan Data Transaksi (History)
            TransactionUser::create([
                'id_user'     => $this->selectedMember->id,
                'total_amount'     => $this->nominalTukar,
                'cashier'     => Auth::user()->name,
                'dateTime' => now()
            ]);

            // B. Kurangi Saldo User (Decrement)
            // Cara aman mengurangi saldo tanpa race condition
            MyAmount::where('user_id', $this->selectedMember->id)
                ->decrement('amount', $this->nominalTukar);

            // C. Update Data di Komponen (Agar UI Realtime)
            $this->selectedMember->refresh();

            DB::commit();

            // 4. Tutup Modal & Reset
            $this->showModal = false;
            $this->reset(['nominalTukar', 'scanInput', 'search']);

            // 5. Beri Notifikasi Sukses
            session()->flash('success', 'Transaksi Berhasil! Saldo berhasil dipotong.');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function render()
    {

        // LOGIK PENCARIAN DI SINI
        $dataMember =  User::query()
            ->where('role', 'users') // 👈 FILTER ROLE
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('id_voucher', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(10);

        // Ambil data voucher untuk ditampilkan (jika perlu)
        $vouchers = Vouchers::whereDate('tenggat_voucher', '>=', Carbon::today())
            ->limit(3)
            ->get();

        // Pastikan view ini adalah view yang ADA input search-nya
        return view('livewire.voucher', [
            'vouchers' => $vouchers,
            'dataMember' => $dataMember
        ]);
    }
}
