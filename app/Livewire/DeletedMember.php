<?php

namespace App\Livewire;

use App\Models\MyAmount;
use App\Models\TransactionUser;
use App\Models\User;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Riwayat Hapus')]

class DeletedMember extends Component
{
    public function recover($id)
    {
        $user = User::withTrashed()->where('id', $id);
        $transaction = TransactionUser::withTrashed()->where('id_user', $id);
        $amount = MyAmount::withTrashed()->where('user_id', $id);
        if ($transaction) {
            $transaction->restore();
        }
        if ($amount) {
            $amount->restore();
        }
        if ($user) {
            $user->restore();
        }

        session()->flash('success', 'Data berhasil direcovery.');
    }

    public function deletePermanent($id)
    {
        $user = User::withTrashed()->where('id', $id);
        $transaction = TransactionUser::withTrashed()->where('id_user', $id);
        $amount = MyAmount::withTrashed()->where('user_id', $id);
        if ($transaction) {
            $transaction->forceDelete();
        }
        if ($amount) {
            $amount->forceDelete();
        }
        if ($user) {
            $user->forceDelete();
        }
        session()->flash('success', 'Data berhasil dihapus permanen');
    }

    public function render()
    {
        $members = User::onlyTrashed()->paginate(10);
        return view('livewire.deleted-member', compact('members'));
    }
}
