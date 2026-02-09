<?php

namespace App\Livewire;

use Carbon\Carbon;
use Livewire\Component;
use App\Livewire\Attendance;
use App\Models\Attendances;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class UserAttendance extends Component
{
    public $rfidInput = '';
    public $showModal = false;
    public $mode = ''; // 'in' (Masuk) atau 'out' (Pulang)

    // Fungsi membuka modal
    public function openModal($selectedMode)
    {
        $this->mode = $selectedMode;
        $this->showModal = true;
        $this->rfidInput = '';

        // Fokus otomatis ke input (diatur via AlpineJS nanti)
        $this->dispatch('focus-rfid');
    }

    // LOGIKA UTAMA: Dijalankan saat Scanner menekan ENTER
    public function handleScan()
    {
        // Gabungkan prefix RFID
        $fullRfid = '229' . $this->rfidInput;

        // 1. Cari employee berdasarkan RFID
        $employee = Employee::where('id_card', $fullRfid)->first();

        if (!$employee) {
            // PERBAIKAN: Gunakan session()->flash
            session()->flash('error', 'RFID tidak terdaftar.');
            $this->rfidInput = '';
            return;
        }

        $today = Carbon::today();
        $now   = Carbon::now()->format('H:i:s');

        /**
         * MODE PRESENSI MASUK
         */
        if ($this->mode === 'in') {
            $exists = Attendances::where('id_employee', $employee->id_card)
                ->whereDate('date', $today)
                ->first();

            if ($exists) {
                session()->flash('error', 'Anda sudah melakukan presensi masuk hari ini.');
            } else {
                Attendances::create([
                    'id_employee' => $fullRfid,
                    'date'        => $today,
                    'check_in'    => $now,
                    'status'      => 'Berangkat',
                ]);

                session()->flash('success', 'Berhasil Presensi Masuk! 💪');
                $this->showModal = false;
            }
        }

        /**
         * MODE PRESENSI PULANG
         */
        else {
            $attendance = Attendances::where('id_employee', $employee->id_card)
                ->whereDate('date', $today)
                ->first();

            if (!$attendance) {
                session()->flash('error', 'Anda belum melakukan presensi masuk hari ini.');
            } elseif ($attendance->check_out) {
                session()->flash('error', 'Anda sudah melakukan presensi pulang.');
            } else {
                $attendance->update([
                    'check_out' => $now,
                    'status'    => 'Hadir',
                ]);

                session()->flash('success', 'Berhasil Presensi Pulang! 👋');
                $this->showModal = false;
            }
        }

        // Reset input RFID
        $this->rfidInput = '';
    }



    public function render()
    {
        // Ambil riwayat absensi harian (hari ini)
        $today = Carbon::today();
        $history = Attendances::with('Employee')
            ->whereDate('date', $today)
            ->latest('date')->orderBy('id', 'desc')
            ->get();

        return view('livewire.user-attendance', [
            'history' => $history
        ]);
    }
}
