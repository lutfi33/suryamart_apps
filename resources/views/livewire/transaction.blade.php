<div>
    {{-- FILTER SECTION (Kode sebelumnya...) --}}
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 mb-6">
        <div class="flex flex-col lg:flex-row justify-between items-end gap-4">
            
            {{-- ... (Bagian Input Search & Date Filter tetap sama) ... --}}
            <div class="w-full lg:flex-1 flex flex-col md:flex-row gap-4">
                <div class="w-full md:w-1/3">
                    <label class="block text-xs font-bold text-slate-500 mb-2 uppercase">Pencarian</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                        <input type="text" wire:model.live.debounce.300ms="search" 
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition-all"
                            placeholder="Cari Nama / ID Transaksi...">
                    </div>
                </div>

                <div class="w-full md:w-2/3 flex gap-2">
                    <div class="w-1/2">
                        <label class="block text-xs font-bold text-slate-500 mb-2 uppercase">Dari Tanggal</label>
                        <input type="date" wire:model.live="dateStart"
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-rose-500 outline-none text-slate-600">
                    </div>
                    <div class="w-1/2">
                        <label class="block text-xs font-bold text-slate-500 mb-2 uppercase">Sampai Tanggal</label>
                        <input type="date" wire:model.live="dateEnd"
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-rose-500 outline-none text-slate-600">
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- SUMMARY & ACTION BAR (Baru) --}}
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
        
        {{-- CARD TOTAL NOMINAL --}}
        <div class="w-full md:w-auto bg-gradient-to-r from-emerald-500 to-teal-600 text-white p-5 rounded-2xl shadow-lg shadow-emerald-500/20 flex items-center gap-4">
            <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-emerald-100 uppercase tracking-wider mb-1">Total Nominal Terpilih</p>
                <h3 class="text-2xl font-black tracking-tight">
                    Rp {{ number_format($totalNominal, 0, ',', '.') }}
                </h3>
            </div>
        </div>

        {{-- TOMBOL CETAK --}}
        <button wire:click="printData" wire:loading.attr="disabled"
            class="w-full md:w-auto bg-rose-700 hover:bg-rose-800 text-white px-6 py-4 rounded-2xl font-bold text-sm flex items-center justify-center gap-2 shadow-lg shadow-rose-700/20 transition-all active:scale-95 disabled:opacity-70 h-full">
            
            <span wire:loading.remove wire:target="printData" class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Laporan
            </span>
            
            <span wire:loading wire:target="printData" class="flex items-center gap-2">
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                Memproses...
            </span>
        </button>
    </div>

    {{-- TABLE DATA (Tetap sama seperti sebelumnya) --}}
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        {{-- ... Isi Tabel ... --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-[10px] uppercase tracking-wider border-b border-slate-100">
                        <th class="px-6 py-4 font-bold">Tanggal</th>
                        <th class="px-6 py-4 font-bold">Customer</th>
                        <th class="px-6 py-4 font-bold">Nominal</th>
                        <th class="px-6 py-4 font-bold text-center">Status</th>
                        <th class="px-6 py-4 font-bold text-center">Cashier</th>
                        <th class="px-6 py-4 font-bold text-center">ID Trx</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($transactions as $trx)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        
                        {{-- Date --}}
                        <td class="px-6 py-4 text-sm text-slate-500">
                            {{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y H:i') }}
                        </td>

                        {{-- Customer Info --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center text-xs font-bold">
                                    {{ substr($trx->user->name ?? 'U', 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">{{ $trx->user->name ?? 'Unknown' }}</p>
                                    <p class="text-xs text-slate-400">{{ $trx->user->categories ?? '-' }}</p>
                                </div>
                            </div>
                        </td>

                        {{-- Amount --}}
                        <td class="px-6 py-4 text-sm font-bold text-slate-700 font-mono">
                            Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                        </td>

                        {{-- Status --}}
                        <td class="px-6 py-4 text-center">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $trx->created_at ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }}">
                                {{ $trx->created_at ? 'Success' : 'Pending' }}
                            </span>
                        </td>

                        {{-- Cashier --}}
                        <td class="px-6 py-4 text-center">
                            <span class="text-xs font-mono text-slate-400 group-hover:text-rose-500 transition-colors">
                                {{ $trx->cashier }}
                            </span>
                        </td>
                        {{-- ID Trx --}}
                        <td class="px-6 py-4 text-center">
                            <span class="text-xs font-mono text-slate-400 group-hover:text-rose-500 transition-colors">
                                #{{ $trx->trx_id ?? $trx->id }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic">
                            Tidak ada data transaksi pada periode / pencarian ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-slate-100">
            {{ $transactions->links() }}
        </div>
    </div>
</div>