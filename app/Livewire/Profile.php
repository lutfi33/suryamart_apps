<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
#[Title('Profile')]
class Profile extends Component
{
    use WithFileUploads;

    public $name, $email, $no_wa, $password, $photo;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->no_wa = $user->contact;
    }

    public function updateProfile()
    {
        $user = User::find(Auth::user()->id);

        $this->validate([
            'name'  => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'no_wa' => 'nullable|numeric',
            'password' => 'nullable|min:8',
        ]);

        $user->name = $this->name;
        $user->email = $this->email;
        $user->contact = $this->no_wa;

        if ($this->password) {
            $user->password = Hash::make($this->password);
        }

        $user->save();

        session()->flash('success', 'Profil Anda telah berhasil diperbarui.');
    }
    
    public function render()
    {
        return view('livewire.profile');
    }
}
