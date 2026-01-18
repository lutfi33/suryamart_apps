<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Riwayat Hapus')]

class DeletedMember extends Component
{
    public function recover($id)
    {
        User::withTrashed()->where('id', $id)->restore();

        session()->flash('success', 'Data berhasil direcovery.');
    }

    public function deletePermanent($id)
{
    User::withTrashed()->where('id', $id)->forceDelete();

    session()->flash('success', 'Data berhasil dihapus permanen');
}

    public function render()
    {
        $members = User::onlyTrashed()->paginate(10);
        return view('livewire.deleted-member', compact('members'));
    }
}
