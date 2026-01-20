<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use App\Models\Categories;
use Livewire\Attributes\Title;
use App\Models\TransactionUser;
use Illuminate\Support\Facades\Hash;

#[Title('Update Data Member')]
class UpdateDataMember extends Component
{
    public $userId;
    public $name, $email, $no_wa, $role, $id_card;
    public $totalSaldo = 0;
    public $vouchers = [];
    public $id_card_prefix = 2520;
    public $id_card_suffix;

    public function mount($id)
    {
        // Ambil user beserta relasi voucher (pivot) untuk history
        $user = User::with(['vouchers', 'userToMyAmount'])->findOrFail($id);


        $this->userId  = $user->id;
        $this->name    = $user->name;
        $this->email   = $user->email;
        $this->no_wa   = $user->contact; // Sesuai mapping db Anda
        $this->role    = $user->categories; // Sesuai mapping db Anda
        $this->id_card = $user->id_voucher;
        if ($this->id_card) {
            $this->id_card_suffix = substr($this->id_card, 4);
        }

        // Hitung Total Saldo dari tabel pivot
        // $this->totalSaldo =
        $this->totalSaldo = $user->userToMyAmount->amount;

        // Ambil data voucher untuk tabel riwayat
        $this->vouchers = $user->vouchers;
    }

    public function update()
    {
        $this->validate([
            'name'             => 'required|min:3',
            'email'            => 'nullable|email',
            'no_wa'            => 'required|numeric',
            'role'             => 'required',
            'id_card_prefix'   => 'required|numeric',
            'id_card_suffix'   => 'required|numeric',
        ]);

        $idCardFull = $this->id_card_prefix . $this->id_card_suffix;
        $user = User::find($this->userId);

        $user->update([
            'name'       => $this->name,
            'email'      => $this->email,
            'contact'    => $this->no_wa,
            'categories' => $this->role,
            'id_voucher' => $idCardFull,
        ]);

        session()->flash('success', 'Informasi member berhasil diperbarui.');
    }


    public function resetPassword()
    {
        try {
            $user = User::find($this->userId);

            // Update password menjadi hash dari email
            $user->update([
                'password' => Hash::make($user->contact)
            ]);

            session()->flash('success', 'Password berhasil direset! Password baru adalah: ' . $user->email);
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal mereset password.');
        }
    }

    public function render()
    {
        $dataCategories = Categories::orderBy('nominal', 'desc')->get();
        $transaksi = TransactionUser::get();
        return view('livewire.update-data-member', compact('transaksi', 'dataCategories'));
    }
}
