<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Voucher')]

class Voucher extends Component
{
public function render()
    {
        return view('livewire.voucher');
    }
}
