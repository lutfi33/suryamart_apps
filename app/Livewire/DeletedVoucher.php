<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\Vouchers;

#[Title('Data Voucher Terhapus')]
class DeletedVoucher extends Component
{
    use WithPagination;
    public function restore($id)
    {
        Vouchers::withTrashed()->where('id', $id)->restore();

        return redirect()->route('evoucher')->with('success', 'Data berhasil direcovery.');
    }

    public function forceDelete($id)
    {
        // Hapus data secara permanen (hard delete)
        $voucher = Vouchers::onlyTrashed()->find($id);

        if ($voucher) {
            $voucher->forceDelete(); // Ini akan menghapus dari DB selamanya
            session()->flash('success', 'Data voucher berhasil dihapus permanen.');
        }
    }

    public function render()
    {
        return view('livewire.deleted-voucher', [
            'dataVoucher' => Vouchers::onlyTrashed()->paginate(10)
        ]);
    }
}
