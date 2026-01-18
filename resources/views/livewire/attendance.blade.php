<div class="space-y-8">
    
    {{-- HEADER & SUMMARY CARD --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        {{-- Card 1: Total Record --}}
        <div class="bg-white p-3 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-2">
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
            </div>
            <div>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Total Jam Kerja Kasir</p>
                <h3 class="text-xl font-black text-slate-800"> 8 Jam <span class="text-xs font-normal text-slate-500">Hari</span></h3>
            </div>
        </div>
    
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-4">
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
            </div>
            <div>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Total Jam Pramuniaga</p>
                <h3 class="text-xl font-black text-slate-800"> 3 Jam <span class="text-xs font-normal text-slate-500">Hari</span></h3>
            </div>
        </div>
    

        {{-- Card 2: Total Jam Kerja (Summary) --}}
        <div class="bg-white p-3 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-2">
            <div class="p-3 bg-pink-50 text-pink-600 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Total Jam Kerja</p>
                <h3 class="text-xl font-black text-slate-800">{{ $totalWorkHours }}</h3>
                <p class="text-[10px] text-slate-400">Dalam periode yang dipilih</p>
            </div>
        </div>

        {{-- Card 3: Action (Export) --}}
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 p-3 rounded-3xl shadow-lg text-white flex flex-col justify-center items-start">
            <p class="text-xs text-slate-400 mb-2">Butuh laporan fisik?</p>
            <button wire:click="downloadExcel" wire:loading.attr="disabled"
                class="flex items-center gap-2 bg-white/10 hover:bg-white/20 px-4 py-2 rounded-xl transition-all font-bold text-sm w-full justify-center">
                <svg wire:loading.remove class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                <svg wire:loading class="w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span>Export Excel</span>
            </button>
        </div>
    </div>

    {{-- FILTER & TABLE SECTION --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        
        {{-- Filter Toolbar --}}
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
            
            {{-- Date Range Picker --}}
            <div class="flex items-center gap-2 bg-white p-1 rounded-xl border border-slate-200 shadow-sm w-full md:w-auto">
                <input type="date" wire:model.live="dateStart" 
                    class="border-none bg-transparent text-sm font-bold text-slate-600 focus:ring-0 rounded-lg cursor-pointer">
                <span class="text-slate-400">-</span>
                <input type="date" wire:model.live="dateEnd" 
                    class="border-none bg-transparent text-sm font-bold text-slate-600 focus:ring-0 rounded-lg cursor-pointer">
            </div>

            {{-- Search Bar --}}
            <div class="relative w-full md:w-64">
                <input type="text" wire:model.live="search" placeholder="Cari Nama Pegawai..." 
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase tracking-wider font-bold border-b border-slate-100">
                        <th class="px-6 py-4">Pegawai</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4 text-center">Jam Masuk</th>
                        <th class="px-6 py-4 text-center">Jam Keluar</th>
                        <th class="px-6 py-4 text-center">Durasi</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm">
                    @forelse($attendances as $item)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            {{-- Nama Pegawai --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-600">
                                        {{ substr($item->Employee->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800">{{ $item->Employee->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $item->Employee->email }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Tanggal --}}
                            <td class="px-6 py-4 font-medium text-slate-600">
                                {{ \Carbon\Carbon::parse($item->date)->translatedFormat('d F Y') }}
                            </td>

                            {{-- Jam Masuk --}}
                            <td class="px-6 py-4 text-center">
                                <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-lg text-xs font-bold">
                                    {{ \Carbon\Carbon::parse($item->check_in)->format('H:i') }}
                                </span>
                            </td>

                            {{-- Jam Keluar --}}
                            <td class="px-6 py-4 text-center">
                                @if($item->check_out)
                                    <span class="bg-rose-50 text-rose-600 px-3 py-1 rounded-lg text-xs font-bold">
                                        {{ \Carbon\Carbon::parse($item->check_out)->format('H:i') }}
                                    </span>
                                @else
                                    <span class="text-slate-300 text-xs italic">--:--</span>
                                @endif
                            </td>

                            {{-- Durasi (Hitung di Blade utk Per-Row) --}}
                            <td class="px-6 py-4 text-center font-mono text-slate-600">
                                @if($item->check_out)
                                    {{ \Carbon\Carbon::parse($item->check_in)->diff(\Carbon\Carbon::parse($item->check_out))->format('%Hh %Im') }}
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4 text-center">x
                                @php
                                    $statusColor = match($item->status) {
                                        'Hadir' => 'bg-emerald-100 text-emerald-700',
                                        'Izin' => 'bg-blue-100 text-blue-700',
                                        'Sakit' => 'bg-amber-100 text-amber-700',
                                        default => 'bg-slate-100 text-slate-600'
                                    };
                                @endphp
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $statusColor }}">
                                    {{ $item->status ?? 'Alpha' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-400 italic">
                                Tidak ada data absensi pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="p-6 border-t border-slate-100">
            {{ $attendances->links() }}
        </div>
    </div>
</div>