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
        // 1. Validasi
        $this->validate([
            'email'    => 'required',
            'password' => 'required',
        ], [
            'email.required'    => 'Email atau Nomor WA wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $input = trim($this->email);

        // 2. Tentukan login via email atau nomor WA
        if (filter_var($input, FILTER_VALIDATE_EMAIL)) {
            // LOGIN VIA EMAIL
            $loginType = 'email';
            $loginValue = $input;
        } else {
            // LOGIN VIA NOMOR WA
            $loginType = 'contact';

            // 🔥 NORMALISASI NOMOR WA (USERNAME)
            $loginValue = preg_replace('/^0/', '62', $input);
            $loginValue = preg_replace('/^\+62/', '62', $loginValue);
        }

        // 🔥 NORMALISASI NOMOR WA (PASSWORD)
        // Kita tampung dulu password inputan user
        $passwordValue = $this->password;

        // Cek apakah password hanya berisi angka (indikasi nomor HP)
        // Jika passwordnya teks biasa (misal: "0812Secret"), kode ini tidak akan dijalankan.
        if (is_numeric($passwordValue)) {
            $passwordValue = preg_replace('/^0/', '62', $passwordValue);
            $passwordValue = preg_replace('/^\+62/', '62', $passwordValue);
        }

        // 3. Susun kredensial
        $credentials = [
            $loginType => $loginValue,
            'password' => $passwordValue, // Gunakan variabel password yang sudah dinormalisasi
        ];

        // 4. Proses login
        if (Auth::attempt($credentials)) {
            session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'cashier') {
                return $this->redirectIntended('/voucher', navigate: true);
            }

            if ($user->role === 'superuser') {
                return $this->redirectIntended('/e-voucher', navigate: true);
            }

            if ($user->role === 'users') {
                return $this->redirectIntended('/statistik', navigate: true);
            }

            return redirect()->back();
        }

        // 5. Error
        $this->addError('email', 'Email / No. WhatsApp atau password salah.');
    }
}
