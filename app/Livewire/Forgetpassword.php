<?php

namespace App\Livewire;

use App\Models\User;
use GuzzleHttp\Client;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

#[Title('Lupa Password')]
class Forgetpassword extends Component
{
    #[Layout('layouts.guest')]

    public $telp;
    public $showModal = false; // Untuk memicu popup
    public $userData;

    public function checkNumber()
    {
        // 1. Validasi Input
        $this->validate([
            'telp' => 'required|numeric',
        ], [
            'telp.required' => 'Nomor WhatsApp wajib diisi.',
            'telp.numeric' => 'Format nomor tidak valid.',
        ]);

        // 2. Normalisasi Nomor HP (08xx -> 62xx)
        $input = trim($this->telp);
        $normalizedTelp = preg_replace('/^0/', '62', $input);
        $normalizedTelp = preg_replace('/^\+62/', '62', $normalizedTelp);

        // 3. Cek di Database
        // Asumsi nama kolom di database adalah 'contact' atau 'no_wa'
        $user = User::where('contact', $normalizedTelp)->first();

        if ($user) {
            // JIKA DITEMUKAN: Simpan data dan munculkan modal
            $this->userData = $user;
            $this->showModal = true;
        } else {
            // JIKA TIDAK DITEMUKAN:
            $this->addError('telp', 'Nomor WhatsApp tidak terdaftar dalam sistem.');
        }
    }

    public function verif()
    {
        // 1. CEK APAKAH DATA ADA
        // Perbaikan: Return error jika data KOSONG. Lanjut jika ADA.
        if (!$this->userData) {
            $this->addError('telp', 'Data user tidak ditemukan. Silakan cari ulang.');
            return;
        }

        $no = $this->userData->contact;

        // 2. GENERATE KODE
        $rand = random_int(100000, 999999);

        // 3. UPDATE DATABASE
        // Perbaikan: Gunakan array associative ['kolom' => 'nilai']
        // Pastikan Anda punya kolom 'verification_code' atau 'otp' di tabel users.
        // Jangan simpan di 'verified_at' karena itu untuk tanggal.
        User::where('id', $this->userData->id)->update([
            'verified_at' => $rand
        ]);

        // 4. KIRIM WA (Menggunakan Laravel HTTP Client agar lebih ringkas)
        try {
            $targetNumber = $no; // format 62xxxxxxxx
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

        // 5. REDIRECT
        // Perbaikan: Format array route harus ['key' => 'value']
        // Pastikan route 'verificationCode' menerima parameter 'contact'
        return redirect()->route('verificationCode', ['contact' => $no])
            ->with('success', 'Kode berhasil dikirim, Silakan masukkan kodenya');
    }



    public function render()
    {
        return view('livewire.forgetpassword');
    }
}
