<div class="max-w-7xl mx-auto space-y-8 pb-10">
    
    {{-- Header & Back Button --}}
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('evoucher') }}" wire:navigate
           class="p-2 bg-white border border-slate-200 rounded-xl text-slate-500 hover:text-rose-600 hover:border-rose-200 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Detail & Manajemen Voucher</h1>
            <p class="text-sm text-slate-500">Edit informasi, kelola pengguna, dan pantau transaksi.</p>
        </div>
    </div>

    {{-- BAGIAN ATAS: FORM EDIT & AKSI --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Kolom Kiri: Form Edit --}}
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                Edit Informasi Voucher
            </h3>

            @if (session()->has('success'))
                <div class="mb-4 p-3 bg-emerald-50 text-emerald-600 text-sm font-bold rounded-xl flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    {{ session('success') }}
                </div>
            @endif

            <form wire:submit="update" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Voucher</label>
                        <input type="text" wire:model="name_voucher" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-indigo-500 font-bold text-slate-700">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nominal (Rp)</label>
                        <input type="number" wire:model="nominal" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Kategori</label>
                        <select wire:model="category" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-indigo-500">
                            <option value="dosen">Dosen</option>
                            <option value="tendik">Tendik</option>
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="umum">Umum</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Tenggat Waktu</label>
                        <input type="date" wire:model="tenggat_voucher" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="pt-4 text-right">
                    <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-600/20 transition-all">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        {{-- Kolom Kanan: Panel Aksi Bahaya --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-rose-50 rounded-full blur-2xl"></div>
            
            <div>
                <h3 class="font-bold text-slate-800 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    Zona Aksi
                </h3>
                <p class="text-sm text-slate-500 mb-6">Tindakan ini akan mempengaruhi seluruh pengguna yang memiliki voucher ini.</p>
            </div>

            <div class="space-y-3">
                <button wire:click="endSeason" 
                        wire:confirm="Yakin ingin mengakhiri musim? Voucher ini akan kadaluarsa untuk semua pengguna."
                        class="w-full py-4 bg-rose-50 text-rose-600 border border-rose-100 hover:bg-rose-600 hover:text-white rounded-xl font-bold transition-all flex flex-col items-center justify-center gap-1 group">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>
                        Akhiri Musim
                    </span>
                    <span class="text-[10px] opacity-70 font-normal group-hover:text-rose-100">Set Expired Sekarang</span>
                </button>
            </div>
        </div>
    </div>

    {{-- BAGIAN BAWAH: 2 TABEL (PENGGUNA & TRANSAKSI) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        {{-- Tabel 1: Daftar Pengguna --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden flex flex-col h-[500px]">
            <div class="p-6 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center sticky top-0">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    Daftar Pemegang Voucher
                </h3>
                <span class="bg-slate-200 text-slate-600 px-2 py-1 rounded text-xs font-bold">Member</span>
            </div>
            <div class="overflow-y-auto flex-1">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-[10px] uppercase text-slate-500 sticky top-0">
                        <tr>
                            <th class="px-6 py-3">Nama Member</th>
                            <th class="px-6 py-3 text-right">Sisa Saldo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-sm">
                        @forelse($users as $user)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-3">
                                    <div class="font-bold text-slate-700">{{ $user->name }}</div>
                                    <div class="text-xs text-slate-400">{{ $user->email }}</div>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <span class="font-mono font-bold text-emerald-600">
                                        Rp {{ number_format($user->pivot->saldo, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="px-6 py-8 text-center text-slate-400 italic">Belum ada pengguna.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tabel 2: Daftar Transaksi --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden flex flex-col h-[500px]">
            <div class="p-6 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center sticky top-0">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                    Riwayat Transaksi
                </h3>
                <span class="bg-slate-200 text-slate-600 px-2 py-1 rounded text-xs font-bold"> Trx</span>
            </div>
            <div class="overflow-y-auto flex-1">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-[10px] uppercase text-slate-500 sticky top-0">
                        <tr>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Keterangan</th>
                            <th class="px-6 py-3 text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-sm">
                        @forelse($transactions as $trx)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-3 text-xs text-slate-500">
                                    {{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y H:i') }}
                                </td>
                                <td class="px-6 py-3 font-medium text-slate-700">
                                    {{ $trx->keterangan ?? 'Pembelian' }}
                                </td>
                                <td class="px-6 py-3 text-right font-bold text-rose-500">
                                    - Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-6 py-8 text-center text-slate-400 italic">Belum ada transaksi menggunakan voucher ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>