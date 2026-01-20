<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Imports\MembersImport;
use App\Models\Categories;
use App\Models\Vouchers;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

#[Title('Member')]
class Member extends Component
{
    // Properti yang terhubung ke wire:model
    public $name, $email, $no_wa, $role, $id_card;
    public $id_unik = 2520;
    use WithPagination; // Aktifkan jika Anda ingin ada halaman (1, 2, 3)

    public $search = ''; // Properti yang terhubung ke wire:model.live
    public function updatingSearch()
    {
        $this->resetPage();
    }
    /**
     * Reset halaman ke nomor 1 setiap kali search berubah
     * Mencegah bug "Data Tidak Ditemukan" jika user sedang di halaman 5
     */

    public function save()
    {
        // 1. Validasi awal
        $this->validate([
            'name'    => 'required|min:3',
            'email'   => 'nullable|email|unique:users,email',
            'no_wa'   => 'required|numeric|unique:users,contact',
            'role'    => 'required',
            'id_card' => 'required',
        ]);

        // 2. Format ID Voucher
        $defaultId = '2520' . $this->id_card;

        // 3. Pengecekan ID Voucher (PERBAIKAN DISINI)
        // Cek apakah ID sudah ada di database
        if (User::where('id_voucher', $defaultId)->exists()) {
            // Tampilkan error spesifik di field id_card
            $this->addError('id_card', 'ID Card ini sudah terdaftar sebagai Member/Voucher.');
            return; // BERHENTI DISINI agar tidak lanjut ke create
        }

        // 4. Format Nomor WA (Menghapus angka 0 di depan jika user mengetik 08xxx)
        $cleanWa = ltrim($this->no_wa, '0');
        $format_wa = '62' . $cleanWa;

        // 5. Simpan Data
        $user = User::create([
            'id_voucher' => $defaultId,
            'name'       => $this->name,
            'email'      => $this->email,
            'categories' => $this->role,
            'contact'    => $format_wa,
            'role'       => 'users',
            'password'   => Hash::make($format_wa),
        ]);

        $user->userToMyAmount()->create([
            'amount'     => 0,
            'id_card'     => $defaultId,
        ]);

        // 6. Reset & Notifikasi
        $this->reset(['name', 'email', 'no_wa', 'role', 'id_card']);

        $this->dispatch('close-modal');
        session()->flash('success', 'Data member berhasil disimpan.');
    }

    // upload by excel
    use WithFileUploads;

    public $file_excel;
    public function importExcel()
    {
        // 1. Validasi File
        $this->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:10240', // Max 10MB
        ]);

        try {
            // 2. Jalankan Proses Import
            Excel::import(new MembersImport, $this->file_excel->getRealPath());

            // 3. Reset Input & Tutup Modal
            $this->reset('file_excel');
            $this->dispatch('close-excel-modal');

            // 4. Notifikasi
            session()->flash('success', 'Data Member berhasil diimport secara massal.');
        } catch (\Exception $e) {
            // Jika ada error (misal: format kolom salah)
            session()->flash('error', 'Gagal import! Periksa kembali format file Anda.');
        }
    }

    public function delete($id)
    {
        try {

            // 2. Cari User
            $user = User::find($id);

            if ($user) {
                // 3. Hapus User
                // Pastikan relasi di database sudah 'ON DELETE CASCADE' jika ingin otomatis hapus voucher
                // Jika tidak, hapus manual relasinya dulu: $user->vouchers()->detach();
                $user->delete();

                session()->flash('success', 'Member berhasil dihapus dari sistem.');
            } else {
                session()->flash('error', 'Member tidak ditemukan.');
            }
        } catch (\Exception $e) {
            // Tangani jika ada error database (misal foreign key constraint)
            session()->flash('error', 'Gagal menghapus: Data ini masih terkait dengan transaksi lain.');
        }
    }

    public function render()
    {
        // Logika Query Pencarian
        $dataCategories = Categories::orderBy('nominal', 'desc')->get();
        $members = User::query()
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



        return view('livewire.member', [
            'members' => $members,
            'dataCategories' => $dataCategories
        ]);
    }
}
