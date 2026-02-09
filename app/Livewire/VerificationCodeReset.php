<?php

namespace App\Livewire;

use App\Models\User;
use GuzzleHttp\Client;
use Mockery\Container;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

#[Title('Verification Code')]
class VerificationCodeReset extends Component
{
    #[Layout('layouts.guest')]

    public $showResetModal = false;
    public $newPassword;
    public $newPassword_confirmation;
    public $contact, $noTelp, $otp, $idData;
    public function mount($contact)
    {
        $user = User::where('contact', $contact)->first();
        $this->noTelp = $user->contact;
        $this->idData = $user->id;
    }

    public function verify()
    {
        // 1. Validasi Input
        $this->validate([
            'otp' => 'required|numeric|digits:6',
        ], [
            'otp.required' => 'Kode verifikasi wajib diisi.',
            'otp.digits'   => 'Kode verifikasi harus 6 digit.',
            'otp.numeric'  => 'Format kode salah.',
        ]);

        // 2. Cari User & Cek Kode
        $user = User::where('contact', $this->contact)->first();

        // Asumsi nama kolom di database adalah 'verification_code'
        if ($user && $user->verified_at == $this->otp) {
            $this->showResetModal = true;
        } else {
            // B. LOGIC GAGAL
            $this->addError('otp', 'Kode verifikasi salah atau kadaluarsa.');
        }
    }

    public function resetPassword()
    {
        // 1. Validasi Password Baru
        $this->validate([
            'newPassword' => 'required|min:6|confirmed', // confirmed akan mencari newPassword_confirmation
        ], [
            'newPassword.required'  => 'Password baru wajib diisi.',
            'newPassword.min'       => 'Password minimal 6 karakter.',
            'newPassword.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // 2. Update Password di Database
        $user = User::where('contact', $this->contact)->first();

        if ($user) {
            $user->update([
                'password'    => Hash::make($this->newPassword),
                'verified_at' => null // Hapus OTP agar tidak bisa dipakai ulang (Opsional tapi disarankan)
            ]);
        }

        // 3. Redirect ke Login
        return redirect()->route('login')->with('success', 'Password berhasil diubah! Silakan login.');
    }

    public function resendCode()
    {
        $rand = random_int(100000, 999999);
        User::where('id', $this->idData)->update([
            'verified_at' => $rand
        ]);

        try {
            $targetNumber = $this->noTelp; // format 62xxxxxxxx
            $message = "Kode Verifikasi 🗝️\n\n"
                . "Silakan masukkan kode berikut untuk reset password:\n\n"
                . "*{$rand}*\n\n"
                . "Jangan bagikan kode ini ke siapapun.";

            $client = new Client([
                'timeout' => 10,
            ]);

            $response = $client->post('https://api.fonnte.com/send', [
                'headers' => [
                    'Authorization' => env('FONNTE_API__KEY'),
                    'Accept'        => 'application/json',
                ],
                'form_params' => [
                    'target'  => $targetNumber,
                    'message' => $message,
                ],
            ]);

            // Ambil body response
            $body = (string) $response->getBody();
            $resBody = json_decode($body, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Response Fonnte bukan JSON');
                Log::error($body);
                return;
            }

            if (($resBody['status'] ?? false) === true) {
                Log::info("OTP Terkirim ke {$targetNumber}");
            } else {
                Log::warning("Gagal kirim OTP. Reason: " . ($resBody['reason'] ?? 'Unknown'));
            }
        } catch (\Exception $e) {

            // Error umum
            Log::error("Fonnte Error: " . $e->getMessage());
        }

        session()->flash('message', "Kode Telah dikirim Ulang");
    }

    public function render()
    {
        return view('livewire.verification-code-reset');
    }
}
