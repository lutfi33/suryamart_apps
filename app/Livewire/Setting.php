<?php

namespace App\Livewire;

use App\Models\Employee;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\WithPagination; // Tambahkan ini agar tabel rapi

class Setting extends Component
{
    use WithPagination;

    // Helper: Reset Form
    public function resetForm()
    {
        $this->reset(['name', 'email', 'no_wa', 'role', 'password', 'memberId', 'editMode', 'name_employee', 'id_card_employee', 'role_employee', 'employeeId']);
    }

    // Properti Data
    public $name, $email, $no_wa, $role, $password, $id_card_employee, $name_employee, $role_employee;

    // Properti State
    public $memberId = null;
    public $editMode = false;
    public $employeeId = null;

    // edit employee
    public function editEmployee($id)
    {
        $employeeData = Employee::findOrFail($id);
        if ($employeeData) {
            $this->employeeId       = $employeeData->id; 
            $this->id_card_employee = $employeeData->id_card;
            $this->name_employee = $employeeData->name;
            $this->role_employee = $employeeData->role;

            $this->editMode = true;
            $this->dispatch('open-employee-modal');
        }
    }

    public function save_employee()
    {
        $this->validate([
            'name_employee' => 'required',
            'role_employee' => 'required',
        ]);

        if ($this->editMode && $this->employeeId) {

            Employee::findOrFail($this->employeeId)->update([
                'id_card' => $this->id_card_employee,
                'name'    => $this->name_employee,
                'role'    => $this->role_employee,
            ]);

            session()->flash('success', 'Data karyawan berhasil diperbarui.');
        } else {

            Employee::create([
                'id_card' => '229' . $this->id_card_employee,
                'name'    => $this->name_employee,
                'role'    => $this->role_employee,
            ]);

            session()->flash('success', 'Data karyawan berhasil ditambahkan.');
        }

        $this->dispatch('close-modal');
        $this->resetForm();
    }

    // 1. FUNGSI SAVE (Menangani Create & Update)
    public function save()
    {
        // A. Aturan Validasi Dinamis
        // Password wajib jika tambah baru, tapi opsional jika edit
        $passwordRule = $this->editMode ? 'nullable|min:6' : 'required|min:6';

        // Email harus unik, tapi abaikan ID milik user yang sedang diedit
        $emailRule = 'required|email|unique:users,email';
        if ($this->editMode) {
            $emailRule .= ',' . $this->memberId;
        }

        $this->validate([
            'name'     => 'required|min:3',
            'email'    => $emailRule,
            'no_wa'    => 'required|numeric',
            'role'     => 'required',
            'password' => $passwordRule,
        ]);

        // B. Eksekusi Simpan
        if ($this->editMode) {
            // --- LOGIKA UPDATE ---
            $user = User::find($this->memberId);
            $nowa = 62 . $this->no_wa;
            $dataUpdate = [
                'name'       => $this->name,
                'email'      => $this->email,
                'contact'    => $nowa, // Mapping ke kolom 'contact'
                'categories' => $this->role,  // Mapping ke kolom 'categories'
                'role'       => $this->role,
            ];

            // Hanya update password jika input tidak kosong
            if (!empty($this->password)) {
                $dataUpdate['password'] = Hash::make($this->password);
            }

            $user->update($dataUpdate);
            session()->flash('success', 'Data user berhasil diperbarui.');
        } else {
            // --- LOGIKA CREATE BARU ---
            User::create([
                'name'       => $this->name,
                'email'      => $this->email,
                'contact'    => $this->no_wa,
                'categories' => $this->role,
                'role'       => $this->role,
                'password'   => Hash::make($this->password),
            ]);
            session()->flash('success', 'User baru berhasil ditambahkan.');
        }

        // C. Bersihkan & Tutup Modal
        $this->resetForm();
        $this->dispatch('close-modal');
    }

    // 2. FUNGSI EDIT (Persiapan Data)
    public function edit($id)
    {
        $member = User::find($id);

        if ($member) {
            // Isi properti form dengan data dari database
            $this->memberId = $member->id; // Gunakan ID Primary Key untuk update
            $this->name     = $member->name;
            $this->email    = $member->email;
            $this->no_wa    = $member->contact; // Ambil dari kolom contact
            $this->role     = $member->role;    // Ambil dari kolom role
            $this->password = ''; // Kosongkan password demi keamanan

            // Ubah state menjadi mode edit & buka modal
            $this->editMode = true;
            $this->dispatch('open-user-modal');
        }
    }



    // 3. FUNGSI CREATE (Persiapan Modal Kosong)
    // Panggil ini di tombol "Tambah User Baru" -> wire:click="create"
    public function create()
    {
        $this->resetForm();
        $this->editMode = false;
        $this->dispatch('open-user-modal');
    }

    // 4. FUNGSI DELETE
    public function delete($id)
    {
        try {
            // Cegah hapus akun sendiri
            if ($id == Auth::user()->id) {
                session()->flash('error', 'Anda tidak bisa menghapus akun sendiri.');
                return redirect()->back();
            }

            $member = User::find($id);
            if ($member) {
                $member->delete();
                session()->flash('success', 'Data member berhasil dihapus.');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghapus data.');
        }
    }

    public function deleteItemEmployee($id)
    {
        $data = Employee::find($id);
        if ($data) {
            $data->delete();
            session()->flash('success', 'Berhasil menghapus data Karyawan');
        } else {
            session()->flash('error', 'Gagal menghapus data.');
        }
    }





    public function render()
    {
        return view('livewire.setting', [
            // Member pakai pagination
            'member' => User::whereIn('role', ['cashier', 'superuser'])
                ->latest()
                ->paginate(10),
            'employee' => Employee::latest()->get(),
        ]);
    }
}
