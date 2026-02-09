<?php

namespace App\Livewire;

use App\Models\Categories;
use App\Models\MyAmount;
use App\Models\User;
use Livewire\Component;
use App\Models\Vouchers;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\DB;

#[Title('Create Voucher')]
class CreateVoucher extends Component
{
    public $searchMember = '';
    public $name_voucher, $nominal, $category = 'semua';
    public $selectedMembers = []; // Array ini menampung ID dari Checkbox

    protected $rules = [
        'name_voucher'    => 'required|string|max:255',
        'nominal'         => 'required|numeric|min:0',
        'category'        => 'required',
    ];

    public function store()
    {
        // 1. Validasi Input
        $this->validate([
            'name_voucher' => 'required|string|max:255',
            'nominal'      => 'required|numeric|min:1',
            'category'     => 'required',
            // Jika kategori 'tertentu', maka selectedMembers wajib dipilih (array tidak boleh kosong)
            'selectedMembers' => 'required_if:category,tertentu|array',
        ]);

        // 2. Logic Penentuan User (Ditaruh sebelum Transaksi agar hemat resource)
        // Menggunakan logic dinamis agar tidak perlu hardcode 'dosen', 'tendik', dll.
        $userIds = match ($this->category) {
            'semua'    => User::where('role', 'users')->pluck('id'),
            'tertentu' => collect($this->selectedMembers), // Ambil dari input manual

            // Default: Cari user berdasarkan nama kategori di database
            // Ini menangani: dosen, tendik, cs, mahasiswa, dan kategori baru di masa depan secara otomatis.
            default    => User::where('categories', $this->category)->pluck('id'),
        };

        // Konversi ke array murni untuk keamanan query whereIn
        $userIdsArray = $userIds->toArray();
        $totalUsers = count($userIdsArray);

        // Cek jika user kosong sebelum memulai transaksi DB
        if ($totalUsers === 0) {
            $this->addError('category', 'Tidak ada user ditemukan untuk kategori ini.');
            return;
        }

        $amountTotal = (int) $totalUsers * (int) $this->nominal;

        // 3. Mulai Transaksi Database
        DB::beginTransaction();
        try {

            // A. Simpan Data Voucher Utama
            $voucher = Vouchers::create([
                'name_voucher'    => $this->name_voucher,
                'categories'      => $this->category,
                'nominal'         => $this->nominal,
                'total_users'     => $totalUsers,
                'totalVoucher'    => $amountTotal,
            ]);

            // B. Update Saldo User (Bulk Update via MyAmount)
            // Hanya update user yang ID-nya ada di list
            if (!empty($userIdsArray)) {
                MyAmount::whereIn('user_id', $userIdsArray)
                    ->increment('amount', $this->nominal);
            }

            // C. Simpan ke Pivot Table (History Voucher per User)
            $pivotData = [];
            $now = now(); // Ambil waktu sekarang sekali saja biar seragam

            foreach ($userIdsArray as $userId) {
                $pivotData[$userId] = [
                    'saldo'      => $this->nominal,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            // Attach data ke tabel pivot (pivot_voucher) dalam satu query batch
            $voucher->toUser()->attach($pivotData);

            DB::commit();

            // 4. Reset & Notifikasi
            $this->reset(['name_voucher', 'nominal', 'category', 'selectedMembers']);
            session()->flash('message', "Berhasil! Voucher didistribusikan ke {$totalUsers} pengguna.");
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function updatedCategory($value)
    {
        // Reset selected members jika pindah dari 'tertentu' ke kategori lain
        if ($value != 'tertentu') {
            $this->selectedMembers = [];
        }

        // ... (kode logic nominal anda yang lama tetap disini) ...
        if ($value == 'tertentu' || empty($value)) {
            $this->nominal = '';
            return;
        }

        $kategori = Categories::where('name_categories', $value)->first();
        if ($kategori) {
            $this->nominal = $kategori->nominal;
        }
    }

    public function removeMember($id)
    {
        // Hapus ID dari array selectedMembers
        $this->selectedMembers = array_diff($this->selectedMembers, [$id]);
        // Re-index array agar rapi (opsional tapi disarankan)
        $this->selectedMembers = array_values($this->selectedMembers);
    }

    public function render()
    {
        // Ambil Data User Detail berdasarkan ID yang dicentang
        $selectedUsersList = [];
        if (!empty($this->selectedMembers)) {
            $selectedUsersList = User::whereIn('id', $this->selectedMembers)->get();
        }

        $dataCategories = Categories::get();

        return view('livewire.create-voucher', [
            'selectedUsersList' => $selectedUsersList, // <-- KIRIM DATA INI KE VIEW
            'dataMember' => User::query()
                ->where('role', 'users')
                ->when($this->searchMember, function ($q) {
                    $q->where('name', 'like', '%' . $this->searchMember . '%');
                })
                ->limit(20)
                ->get(),
            'dataCategories' => $dataCategories,
        ]);
    }
}
