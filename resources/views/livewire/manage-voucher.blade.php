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
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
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
                        <input type="number" readonly wire:model="nominal" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Kategori</label>
                        <select wire:model="category" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-indigo-500">
                            <option value="{{ $category }}">{{ $category }}</option>
                            @foreach ($dataCategories as $item)
                                <option value="{{ $item->name_categories }}">{{ $item->name_categories }}</option>
                            @endforeach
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
    </div>

    {{-- BAGIAN BAWAH: 2 TABEL (PENGGUNA & TRANSAKSI) --}}
    <div class="grid grid-cols-1 lg:grid-cols-1 gap-8">
        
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
                            <th class="px-6 py-3 text-right">Saldo</th>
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


    </div>
</div>