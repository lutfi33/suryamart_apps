<?php

namespace App\Livewire;

use Livewire\Component;

class Transaction extends Component
{

    public $task;
    public $data = [];

    public function submit(){
        $this->data[] = $this->task;
    }
    public function render()
    {
        return view('livewire.transaction');
    }
}
