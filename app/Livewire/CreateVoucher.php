<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use App\Livewire\Voucher;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\DB;

#[Title('Create Voucher')]
class CreateVoucher extends Component
{
    public $searchMember = '';
    public $nama_voucher, $nominal, $tenggat, $category = 'semua';
    public $selectedMembers = []; // Array ini menampung ID dari Checkbox

    public function store()
    {
        // Validasi
        $this->validate([
            'nama_voucher' => 'required|string|max:255',
            'nominal'      => 'required|numeric|min:0',
            'tenggat'      => 'required',
            'category'     => 'required',
            // Validasi tambahan: Jika kategori 'tertentu', minimal harus pilih 1 member
            'selectedMembers' => $this->category == 'tertentu' ? 'required|array|min:1' : 'nullable',
        ]);

        DB::beginTransaction();
        try {
            // 1. Simpan Data Master Voucher
            $voucher = Voucher::create([
                'name_voucher' => $this->nama_voucher,
                'categories'     => $this->category,
                'nominal'      => $this->nominal,
                'tenggat_voucher' => $this->tenggat,
                'total_voucher' => $this->tenggat,
            ]);

            // 2. Tentukan Siapa yang Dapat (Mengambil ID User)
            // Hasilnya harus berupa Collection atau Array berisi ID User
            $userIds = match ($this->category) {
                'semua'     => User::where('role', '!=', 'superuser')->pluck('id'), // Contoh filter
                'dosen'     => User::where('role', 'dosen')->pluck('id'), // Sesuaikan nama kolom di DB (role/categories)
                'tendik'    => User::where('role', 'tendik')->pluck('id'),
                'mahasiswa' => User::where('role', 'mahasiswa')->pluck('id'),
                'tertentu'  => $this->selectedMembers, // <--- PERBAIKAN 2: Langsung ambil array property
                default     => [],
            };

            // 3. Persiapkan Data untuk Pivot (Menambahkan Saldo)
            $dataToSync = [];
            foreach ($userIds as $userId) {
                // Key array adalah User ID, Value adalah kolom tambahan di pivot
                $dataToSync[$userId] = ['saldo' => $this->nominal];
            }

            // 4. Eksekusi Simpan ke Pivot (SINTAKS PENTING)
            if (!empty($dataToSync)) {
                $voucher->users()->sync($dataToSync);
            }

            DB::commit();
            session()->flash('success', 'Voucher berhasil digenerate untuk ' . count($dataToSync) . ' pengguna.');

            return $this->redirect(route('vouchers.index'), navigate: true);
        } catch (\Exception $e) {
            DB::rollBack();
            // Debugging: Munculkan pesan error asli jika gagal
            session()->flash('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.create-voucher', [
            'dataMember' => User::query()
                ->where('role', 'users') // Filter utama: wajib role users
                ->when($this->searchMember, function ($q) {
                    // Mengelompokkan pencarian agar tidak merusak filter 'role'
                    $q->where(function ($query) {
                        $query->where('nama', 'like', '%' . $this->searchMember . '%')
                            ->orWhere('email', 'like', '%' . $this->searchMember . '%');
                        // Ganti 'email' atau 'id' sesuai kebutuhan pencarian Anda
                    });
                })
                ->limit(20)
                ->get()
        ]);
    }
}
