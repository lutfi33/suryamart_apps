<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use App\Models\Vouchers;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\DB;

#[Title('Create Voucher')]
class CreateVoucher extends Component
{
    public $searchMember = '';
    public $name_voucher, $nominal, $tenggat, $category = 'semua';
    public $selectedMembers = []; // Array ini menampung ID dari Checkbox

    protected $rules = [
        'name_voucher'    => 'required|string|max:255',
        'nominal'         => 'required|numeric|min:0',
        'tenggat' => 'required',
        'category'        => 'required',
    ];

    public function store()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            // 1. Tentukan Target User
            $userIds = match ($this->category) {
                'semua'     => User::where('role', 'users')->pluck('id'), // Ambil semua ID user
                'dosen'     => User::where('categories', 'dosen')->pluck('id'), // Sesuaikan nama kolom di tabel users (categories/role)
                'tendik'    => User::where('categories', 'tendik')->pluck('id'),
                'mahasiswa' => User::where('categories', 'mahasiswa')->pluck('id'),
                'tertentu'  => collect($this->selectedMembers), // Dari array manual
                default     => collect([]),
            };

            // Hitung total user untuk kolom total_users
            $totalUsers = count($userIds);

            if ($totalUsers === 0) {
                $this->addError('category', 'Tidak ada user ditemukan untuk kategori ini.');
                return;
            }

            $amountTotal = $totalUsers * $this->nominal;
            // 2. Simpan Data Voucher Utama
            // Input type="month" menghasilkan "YYYY-MM", kita tambah "-01" agar valid masuk database timestamp/date
            $formattedDate = $this->tenggat . '-01';

            $voucher = Vouchers::create([
                'name_voucher'    => $this->name_voucher,
                'categories'      => $this->category,
                'nominal'         => $this->nominal,
                'tenggat_voucher' => $formattedDate,
                'total_users'     => $totalUsers,
                'totalVoucher'     => $amountTotal,
            ]);

            // 3. Simpan ke Pivot (pivot_voucher)
            // Kita perlu menyisipkan data 'saldo' ke tabel pivot
            $pivotData = [];
            foreach ($userIds as $userId) {
                $pivotData[$userId] = [
                    'saldo' => $this->nominal // Saldo awal = Nominal Voucher
                ];
            }

            // Gunakan sync/attach untuk insert batch ke pivot
            $voucher->toUser()->attach($pivotData);

            DB::commit();

            // Reset form dan beri notifikasi
            $this->reset(['name_voucher', 'nominal', 'tenggat', 'category', 'selectedMembers']);
            session()->flash('message', 'Voucher berhasil dibuat dan didistribusikan ke ' . $totalUsers . ' pengguna.');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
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
