<div class="space-y-8" x-data="{ openModal: false, editMode: false }">
    <x-slot name="title">Manajemen Voucher & Promo</x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-pink-50 text-pink-600 rounded-2xl flex items-center justify-center">

                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Voucher</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $voucherView }}</h3>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Member</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $memberTotal }}</h3>
                </div>
            </div>
        </div>

        <div class="bg-slate-900 p-6 rounded-3xl shadow-xl lg:col-span-2 relative overflow-hidden text-white">
            <div class="relative z-10 flex justify-between items-center">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Sisa Nominal Anggaran Voucher
                    </p>
                    <h3 class="text-3xl font-extrabold mt-1">Rp 12.500.000</h3>
                </div>
                <div class="text-right">
                    <p class="text-[10px] text-slate-400 font-bold uppercase">Terdistribusi</p>
                    <p class="text-sm font-bold text-pink-500">85% dari Rp 15Jt</p>
                </div>
            </div>
            <div class="mt-4 h-2 bg-slate-800 rounded-full">
                <div class="h-full bg-pink-600 rounded-full" style="width: 85%"></div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50">
            <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                {{-- <x-icon name="statistic" class="w-4 h-4 text-pink-600" /> --}}
                Rekapan Sisa Anggaran
            </h4>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50/50 text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <tr>
                        <th class="px-6 py-3">Bulan</th>
                        <th class="px-6 py-3">Total Anggaran</th>
                        <th class="px-6 py-3">Terserap</th>
                        <th class="px-6 py-3">Sisa Saldo</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm">
                    @php
                        $months = ['Januari', 'Februari', 'Maret', 'April'];
                    @endphp
                    {{-- @foreach ($months as $month)
                <tr class="hover:bg-slate-50/30 transition-colors text-slate-600 font-medium">
                    <td class="px-6 py-4 font-bold text-slate-800">{{ $month }}</td>
                    <td class="px-6 py-4">Rp 5.000.000</td>
                    <td class="px-6 py-4 text-rose-500">- Rp 3.200.000</td>
                    <td class="px-6 py-4 font-bold text-emerald-600">Rp 1.800.000</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-emerald-100 text-emerald-600 text-[10px] font-bold rounded-lg uppercase">Sehat</span>
                    </td>
                </tr>
                @endforeach --}}
                </tbody>
            </table>
        </div>
    </div>

    <div
        class="bg-white p-4 rounded-3xl border border-slate-100 shadow-sm flex flex-col lg:flex-row gap-4 justify-between items-center">
        <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
            <div class="relative flex-1 md:w-64">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text" wire:model.live="search"
                    class="w-full bg-slate-50 border-none rounded-xl py-2 pl-10 text-sm focus:ring-2 focus:ring-pink-500"
                    placeholder="Cari voucher...">
            </div>
            <select wire:model.live="filterCategory"
                class="bg-slate-50 border-none rounded-xl py-2 text-sm focus:ring-2 focus:ring-pink-500 text-slate-600 font-medium">
                <option value="">Semua Kategori</option>
                <option value="diskon">Diskon Belanja</option>
                <option value="ongkir">Gratis Ongkir</option>
                <option value="cashback">Cashback</option>
            </select>
            <input type="date" wire:model.live="filterDate"
                class="bg-slate-50 border-none rounded-xl py-2 text-sm focus:ring-2 focus:ring-pink-500 text-slate-600">
        </div>

        <a href="{{ route('vouchers.create') }}" wire:navigate
            class="w-full lg:w-auto px-6 py-2.5 bg-pink-600 text-white rounded-xl font-bold hover:bg-pink-700 transition-all shadow-lg shadow-pink-600/20 flex items-center justify-center gap-2">
            {{-- <x-icon name="plus" class="w-5 h-5" /> --}}
            Buat Voucher Baru
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-[10px] uppercase tracking-[0.15em] font-black">
                        <th class="px-6 py-4">Nama Voucher</th>
                        <th class="px-6 py-4">Nominal</th>
                        <th class="px-6 py-4">Stok / Terpakai</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Tenggat</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    {{-- @forelse($vouchers as $v)
                    <tr class="hover:bg-slate-50/30 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="font-bold text-slate-800 tracking-tight">{{ $v->nama }}</span>
                                <span class="text-[10px] font-mono text-pink-500 uppercase">CODE: {{ $v->kode }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-700">Rp {{ number_format($v->nominal, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 h-1.5 bg-slate-100 rounded-full w-20 overflow-hidden">
                                    <div class="h-full bg-indigo-500" style="width: {{ ($v->jumlah_pengguna / $v->jumlah_nominal) * 100 }}%"></div>
                                </div>
                                <span class="text-xs font-bold text-slate-600">{{ $v->jumlah_pengguna }}/{{ $v->jumlah_nominal }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[10px] font-black uppercase">{{ $v->kategori }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-slate-700 font-medium">{{ \Carbon\Carbon::parse($v->tenggat)->format('d M Y') }}</span>
                                <span class="text-[10px] {{ \Carbon\Carbon::parse($v->tenggat)->isPast() ? 'text-rose-500' : 'text-emerald-500' }} font-bold">
                                    {{ \Carbon\Carbon::parse($v->tenggat)->isPast() ? 'Expired' : 'Aktif' }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                                <button class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    @endforelse --}}
                </tbody>
            </table>
        </div>
    </div>
</div>
