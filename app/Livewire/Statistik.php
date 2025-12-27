<?php

namespace App\Livewire;

use Livewire\Component;
use App\Livewire\Transaction;
use App\Models\TransactionUser;
use Livewire\Attributes\Title;
#[Title('Statistik')]
class Statistik extends Component
{
    public function render()
    {
        return view('livewire.statistik', ['transactions' => TransactionUser::limit(4)->get()]);
    }
}
