<?php

namespace App\Livewire;

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use App\Models\Vouchers;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

#[Title('Penukaran Voucher')]

class Voucher extends Component
{
    // scan
    public $scanInput = ''; // <--- Tambahkan ini untuk input scan
    // Fungsi untuk menangani hasil scan
    public function handleScan()
    {
        // 1. Validasi input
        if (empty($this->scanInput)) {
            return;
        }

        // 2. Cari Member berdasarkan id_voucher
        // Pastikan nama kolom database sesuai (misal: 'id_voucher', 'card_number', atau 'rfid')
        $member = User::where('id_voucher', $this->scanInput)
            ->with('vouchers')
            ->first();

        if ($member) {
            // JIKA KETEMU: Panggil fungsi selectMember yang sudah Anda buat sebelumnya
            // Ini akan otomatis mengisi data dan membuka modal ($this->showModal = true)
            $this->selectMember($member->id);

            // Reset input scan agar siap untuk orang berikutnya
            $this->scanInput = '';

            // Opsional: Kirim notifikasi sukses
            // session()->flash('success', 'Member ditemukan!');
        } else {
            // JIKA TIDAK KETEMU
            session()->flash('error', 'ID Kartu tidak terdaftar.');
            $this->scanInput = '';
        }
    }
    // ------------------

    public $search = '';
    // public $dataMember = []; // Karena public, ini otomatis bisa diakses di Blade

    // Properti Modal & Transaksi
    public $selectedMember = null;
    public $selectedVoucherId = null;
    public $nominalTukar = '';
    public $showModal = false;

    // Fungsi selectMember TETAP SAMA
    public function selectMember($id)
    {
        $this->selectedMember = User::with(['vouchers' => function ($q) {
            $q->whereDate('tenggat_voucher', '>=', Carbon::today());
        }])
            ->whereHas('vouchers', function ($q) {
                $q->whereDate('tenggat_voucher', '>=', Carbon::today());
            })
            ->find($id);
        $this->nominalTukar = '';
        $this->selectedVoucherId = null;
        $this->showModal = true;

        // Opsional: Reset pencarian setelah memilih
        $this->search = '';
    }

    public function processTransaction()
    {
        $this->validate([
            'selectedVoucherId' => 'required',
            'nominalTukar' => 'required|numeric|min:1',
        ]);

        // Logika simpan...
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
