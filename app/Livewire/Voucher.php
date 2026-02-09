<?php

namespace App\Livewire;

use Carbon\Carbon;
use App\Models\User;
use GuzzleHttp\Client;
use Livewire\Component;
use App\Models\MyAmount;
use App\Models\Vouchers;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\TransactionUser;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

#[Title('Penukaran Voucher')]

class Voucher extends Component
{
    // scan
    public $scanInput = '';

    // Fungsi ini dipanggil saat scanner menekan Enter
    public function handleScan()
    {
        // 1. Validasi input kosong
        if (empty($this->scanInput)) {
            return;
        }

        // 2. Cari Member berdasarkan ID Voucher (Sesuaikan nama kolom di DB)
        // Misal kolom di DB adalah 'id_voucher' atau 'card_number'
        $fullId = 2520 . $this->scanInput;
        $member = User::where('id_voucher', $fullId)
            ->with('vouchers') // Eager load relasi voucher
            ->first();

        if ($member) {
            // JIKA KETEMU:
            // Panggil fungsi selectMember yang sudah ada (untuk set data member & buka modal)
            $this->selectMember($member->id);

            // Reset input scan agar siap untuk orang berikutnya
            $this->scanInput = '';

            // Opsional: Kirim notifikasi sukses (jika perlu)
            // session()->flash('success', 'Member ditemukan!');
        } else {
            // JIKA TIDAK KETEMU:
            session()->flash('error', 'ID Kartu tidak terdaftar.');
            $this->scanInput = ''; // Reset input
        }
    }


    public $search = '';
    // public $dataMember = []; // Karena public, ini otomatis bisa diakses di Blade

    // Properti Modal & Transaksi
    public $selectedMember = null;
    public $selectedVoucherId = null;
    public $nominalTukar = '';
    public $showModal = false;
    public $saldo = '';

    // Fungsi selectMember TETAP SAMA
    public function selectMember($id)
    {
        $this->selectedMember = User::with(['userToMyAmount'])->find($id);
        $this->saldo = $this->selectedMember->userToMyAmount->amount ?? 0;
        $this->nominalTukar = '';
        $this->selectedVoucherId = null;
        $this->showModal = true;

        // Opsional: Reset pencarian setelah memilih
        $this->search = '';
    }

    /**
     * Tombol: Proses Transaksi (Tanpa WA)
     */
    public function processTransaction()
    {
        $this->handleTransaction(false);
    }

    /**
     * Tombol: Proses & Kirim WA
     */
    public function prosesAndSend()
    {
        $this->handleTransaction(true);
    }

    /**
     * Logika Utama (Private)
     */
    private function handleTransaction($sendNotification = false)
    {
        // 1. Validasi Input
        $this->validate([
            'nominalTukar' => 'required|numeric|min:1000',
        ], [
            'nominalTukar.required' => 'Nominal harus diisi.',
            'nominalTukar.min'      => 'Minimal transaksi Rp 1.000',
        ]);

        // 2. Cek Saldo (Gunakan Eager Loading di query selectMember sebelumnya agar lebih efisien)
        // Asumsi: $this->selectedMember sudah terisi user object
        $currentSaldo = $this->selectedMember->userToMyAmount->amount ?? 0;

        if ($this->nominalTukar > $currentSaldo) {
            $this->addError('nominalTukar', 'Saldo tidak mencukupi.');
            return;
        }

        // Simpan nilai ke variabel lokal sebelum di-reset nanti
        $nominal = $this->nominalTukar;
        $member  = $this->selectedMember;
        $kasir   = Auth::user()->name;

        DB::beginTransaction();
        try {
            // A. Simpan History
            TransactionUser::create([
                'id_user'      => $member->id,
                'total_amount' => $nominal,
                'cashier'      => $kasir,
                'dateTime'     => now(),
            ]);

            // B. Kurangi Saldo
            MyAmount::where('user_id', $member->id)->decrement('amount', $nominal);

            // C. Refresh Data Member untuk mendapatkan saldo terbaru
            $member->refresh();
            $newSaldo = $member->userToMyAmount->amount;

            // D. Kirim Notifikasi WA (Jika diminta & Transaksi DB Berhasil)
            if ($sendNotification) {
                $this->sendWhatsAppNotification($member, $nominal, $newSaldo, $kasir);
            }

            DB::commit();

            // E. Reset & Tutup Modal
            $this->showModal = false;
            $this->reset(['nominalTukar', 'scanInput', 'search']);

            session()->flash('success', 'Penggunaan Voucher Belanja Berhasil' . ($sendNotification ? ' & Notifikasi Terkirim!' : '!'));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Transaction Error: " . $e->getMessage());
            session()->flash('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Fungsi Terpisah untuk Kirim WA
     */
    private function sendWhatsAppNotification($member, $nominal, $saldo, $kasir)
    {
        try {
            $targetNumber = $member->contact; // Asumsi contact sudah format 62xxx

            // Format Pesan
            $message = "Yth. Member Surya Mart😇, \n*{$member->name}*\n\n"
                . "Berikut detail transaksi penukaran voucher Anda:\n\n"
                . "📅 Tanggal : *" . now()->format('d M Y H:i') . "*\n"
                . "💰 Nominal : *Rp " . number_format($nominal, 0, ',', '.') . "*\n"
                . "💳 Sisa Saldo : *Rp " . number_format($saldo, 0, ',', '.') . "*\n"
                . "💁 Kasir : {$kasir}\n\n"
                . "Terima kasih telah berbelanja di Surya Mart 🙏🏻.\n"
                . "Cek info penggunaan voucher hanya di www.suryamart.id\n\n"
                . "Gabung Saluran Promo Harian Surya Mart: https://whatsapp.com/channel/0029VbC7vyH42DcbplnMCC0o";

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
    }

    public function render()
    {

        // LOGIK PENCARIAN DI SINI
        $dataMember =  User::query()
            ->where('role', 'users') // 👈 FILTER ROLE
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('id_voucher', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(10);

        // Ambil data voucher untuk ditampilkan (jika perlu)
        $vouchers = Vouchers::limit(3)
            ->get();

        $nowTransaction = TransactionUser::where('cashier', Auth::user()->name)
            ->whereDate('created_at', Carbon::today())
            ->sum('total_amount');

        // Pastikan view ini adalah view yang ADA input search-nya
        return view('livewire.voucher', [
            'vouchers' => $vouchers,
            'dataMember' => $dataMember,
            'nowTransaction' => $nowTransaction
        ]);
    }
}
