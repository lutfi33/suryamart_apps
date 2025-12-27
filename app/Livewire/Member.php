<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Imports\MembersImport;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
#[Title('Member')]
class Member extends Component
{
    // Properti yang terhubung ke wire:model
    public $name, $email, $no_wa, $role, $id_card;
    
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
        // Validasi data
        $validated = $this->validate([
            'name'  => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'no_wa' => 'required|numeric',
            'role'  => 'required',
            'id_card'  => 'nullable',
        ]);


        $defaultId = 252512 . $this->id_card;

        // Simpan ke model User
        User::create([
            'id_voucher' => $defaultId,
            'name'     => $this->name,
            'email'    => $this->email,
            'categories'    => $this->role,
            'contact'    => $this->no_wa,
            'role'     => 'users',
            'password' => Hash::make($this->no_wa), // Password default
        ]);

        // Reset form setelah simpan
        $this->reset(['name', 'email', 'no_wa', 'role']);

        // Kirim notifikasi atau tutup modal via browser event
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


    public function render()
    {
       // Logika Query Pencarian
        $members = User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('id_voucher', 'like', '%' . $this->search . '%')
                      ->orWhere('role', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->latest() // Urutkan dari yang terbaru
            ->paginate(10); // Ambil 10 data per halaman

        return view('livewire.member', [
            'members' => $members
        ]);
    }
}
