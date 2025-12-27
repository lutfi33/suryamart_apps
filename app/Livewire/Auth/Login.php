<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Login extends Component
{
    #[Layout('layouts.guest')]
    public function render()
    {
        return view('livewire.auth.login');
    }

    // Kita tetap gunakan nama variabel $email agar tidak perlu ubah banyak di blade,
    // tapi fungsinya sekarang sebagai "Identifier" (Bisa Email / No WA)
    public $email = ''; 
    public $password = '';

    public function login()
    {
        // 1. Validasi (Hapus rule |email karena bisa jadi inputnya angka/no wa)
        $this->validate([
            'email'    => 'required', 
            'password' => 'required',
        ], [
            'email.required' => 'Email atau Nomor WA wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // 2. Tentukan Login Pakai Apa? (Email atau Contact)
        // Cek apakah inputan adalah format email yang valid?
        $loginType = filter_var($this->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'contact';

        // 3. Susun Kredensial
        $credentials = [
            $loginType => $this->email, // 'email' => input ATAU 'contact' => input
            'password' => $this->password
        ];

        // 4. Eksekusi Login
        if (Auth::attempt($credentials)) {
            session()->regenerate();

            $user = Auth::user();

            // Redirect sesuai Role
            if ($user->role === 'cashier') {
                return $this->redirectIntended(default: '/voucher', navigate: true);
            }

            if ($user->role === 'superuser') {
                return $this->redirectIntended(default: '/e-voucher', navigate: true);
            }

            return $this->redirectIntended(default: '/statistik', navigate: true);
        }

        // 5. Error Handler
        $this->addError('email', 'Email/No. WA atau password salah.');
    }
}