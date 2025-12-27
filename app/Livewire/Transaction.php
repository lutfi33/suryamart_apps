<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Transaction')]

class Transaction extends Component
{

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.transaction');
    }
}
