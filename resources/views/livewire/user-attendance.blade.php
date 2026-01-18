<div class="space-y-8" x-data="{ showModal: @entangle('showModal') }">



    {{-- HEADER: WELCOME --}}

    {{-- HEADER: WELCOME --}}
    <div
        class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Halo, {{ Auth::user()->name }} 👋</h1>
            <p class="text-slate-500">Jangan lupa absen tepat waktu ya!</p>
        </div>
        <div class="text-right">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Waktu Server</p>
            <p class="text-3xl font-black text-slate-800 font-mono">{{ now()->format('H:i') }}</p>
            <p class="text-sm text-slate-500">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
    </div>


    {{-- ACTION BUTTONS (MASUK & PULANG) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Tombol Masuk --}}
        <button wire:click="openModal('in')"
            class="group relative overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-600 p-8 rounded-3xl shadow-lg shadow-emerald-500/20 text-left hover:scale-[1.02] transition-all cursor-pointer">
            <div class="absolute right-0 top-0 p-6 opacity-10 group-hover:scale-110 transition-transform">
                <svg class="w-32 h-32 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
            </div>
            <p class="text-emerald-100 font-bold uppercase tracking-widest mb-2">Shift Pagi</p>
            <h3 class="text-3xl font-black text-white mb-1">Presensi Masuk</h3>
            <p class="text-emerald-50 text-sm">Klik untuk scan kartu masuk</p>
        </button>

        {{-- Tombol Pulang --}}
        <button wire:click="openModal('out')"
            class="group relative overflow-hidden bg-gradient-to-br from-rose-500 to-rose-600 p-8 rounded-3xl shadow-lg shadow-rose-500/20 text-left hover:scale-[1.02] transition-all cursor-pointer">
            <div class="absolute right-0 top-0 p-6 opacity-10 group-hover:scale-110 transition-transform">
                <svg class="w-32 h-32 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </div>
            <p class="text-rose-100 font-bold uppercase tracking-widest mb-2">Selesai Kerja</p>
            <h3 class="text-3xl font-black text-white mb-1">Presensi Pulang</h3>
            <p class="text-rose-50 text-sm">Klik untuk scan kartu pulang</p>
        </button>

    </div>

        {{-- Ini akan muncul setelah modal tertutup --}}
    @if (session()->has('success'))
        <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl shadow-sm mb-4 flex justify-between items-center"
             x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <p class="font-bold">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-emerald-500 hover:text-emerald-800">&times;</button>
        </div>
    @endif
    

    {{-- TABEL RIWAYAT ABSENSI --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-bold text-slate-800">Riwayat Absensi Terakhir</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-400 font-bold">
                    <tr>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Masuk</th>
                        <th class="px-6 py-4">Pulang</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm">
                    @forelse($history as $item)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 font-bold text-slate-700">
                                {{ \Carbon\Carbon::parse($item->date)->translatedFormat('d F Y') }}
                            </td>

                            {{-- Nama Pegawai --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-600">
                                        {{ substr($item->Employee->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800">{{ $item->Employee->name}}</p>
                                        <p class="text-xs text-slate-400">{{ $item->Employee->role }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-lg font-bold">
                                    {{ \Carbon\Carbon::parse($item->check_in)->format('H:i') }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($item->check_out)
                                    <span class="bg-rose-50 text-rose-600 px-3 py-1 rounded-lg font-bold">
                                        {{ \Carbon\Carbon::parse($item->check_out)->format('H:i') }}
                                    </span>
                                @else
                                    <span class="text-slate-300 italic">--:--</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-1 bg-slate-100 text-slate-600 rounded text-xs font-bold uppercase">{{ $item->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-400 italic">Belum ada riwayat
                                absensi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    {{-- MODAL SCANNER RFID --}}
    <template x-teleport="body">
        <div x-show="showModal" x-cloak
            class="fixed inset-0 z-[999] flex items-center justify-center p-4 backdrop-blur-sm bg-slate-900/60"
            x-transition.opacity>

            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden relative"
                @click.away="showModal = false" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                {{-- Header Modal --}}
                <div
                    class="h-32 {{ $mode === 'in' ? 'bg-emerald-500' : 'bg-rose-500' }} flex items-center justify-center relative">
                    <button wire:click="$set('showModal', false)"
                        class="absolute top-4 right-4 text-white/70 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <svg class="w-20 h-20 text-white animate-pulse" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.23-2.845.678-4.118M7.38 7.38a1.75 1.75 0 100 3.5 1.75 1.75 0 000-3.5z" />
                    </svg>
                </div>

                {{-- Body Modal --}}
                <div class="p-8 text-center space-y-6">
                    <div>
                        <h3 class="text-2xl font-black text-slate-800">
                            {{ $mode === 'in' ? 'Scan Kartu Masuk' : 'Scan Kartu Pulang' }}
                        </h3>
                        <p class="text-slate-500 mt-2">Tempelkan kartu RFID Anda pada alat scanner untuk konfirmasi.</p>
                    </div>

                    {{-- Flash Message Modal --}}
                    @if (session()->has('error'))
                        <div class="bg-rose-50 text-rose-600 p-3 rounded-xl text-sm font-bold animate-bounce">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if (session()->has('success'))
                        <div class="bg-emerald-50 text-emerald-600 p-3 rounded-xl text-sm font-bold animate-bounce">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Input Tersembunyi tapi Fokus --}}
                    <div class="relative group" x-data x-init="$watch('showModal', value => { if (value) $nextTick(() => $refs.rfidInput.focus()) })"
                        @focus-rfid.window="$refs.rfidInput.focus()">

                        <input type="text" x-ref="rfidInput" wire:model="rfidInput"
                            wire:keydown.enter="handleScan"
                            class="w-full bg-slate-100 border-2 border-transparent focus:bg-white focus:border-{{ $mode === 'in' ? 'emerald' : 'rose' }}-500 rounded-2xl py-4 px-6 text-center font-mono text-lg tracking-widest transition-all outline-none"
                            placeholder="Menunggu Scan..." autocomplete="off" autofocus>

                        {{-- Loading Indicator --}}
                        <div wire:loading wire:target="handleScan" class="absolute right-4 top-1/2 -translate-y-1/2">
                            <svg class="animate-spin h-5 w-5 text-{{ $mode === 'in' ? 'emerald' : 'rose' }}-500"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400">Pastikan kursor aktif di kolom input di atas.</p>
                </div>

            </div>
        </div>
    </template>

</div>
