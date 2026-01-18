<div x-data="{ activeTab: 'scan', showModal: @entangle('showModal') }" class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Input Voucher Member</h2>
            <p class="text-sm text-slate-500 mt-1">Pilih metode identifikasi member untuk memberikan voucher.</p>
        </div>

        <div class="flex bg-slate-200/50 p-1 rounded-xl w-fit">
            <button @click="activeTab = 'scan'"
                :class="activeTab === 'scan' ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-bold transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
                Scan Kartu
            </button>
            <button @click="activeTab = 'search'"
                :class="activeTab === 'search' ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-bold transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Cari Nama
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100 min-h-[400px]">

                <div x-show="activeTab === 'scan'" x-transition:enter.duration.300ms>
                    <div class="max-w-md mx-auto text-center space-y-6 py-10">
                        <div
                            class="w-32 h-32 bg-pink-50 text-pink-600 rounded-full flex items-center justify-center mx-auto ring-8 ring-pink-50/50">
                            <svg class="w-16 h-16 animate-pulse" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-800">Siap Melakukan Scan</h3>
                            <p class="text-slate-500 mt-2">Tempelkan kartu member pada scanner atau masukkan ID kartu
                                secara manual di bawah ini.</p>
                        </div>
                        <div class="relative">
                            <input type="text" autofocus
                                class="w-full bg-slate-100 border-none rounded-2xl py-4 px-6 text-center text-2xl font-mono tracking-[0.5em] focus:ring-2 focus:ring-pink-500 transition-all"
                                placeholder="---- ---- ----">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400">
                                <kbd
                                    class="px-2 py-1 bg-white rounded border border-slate-200 shadow-sm text-xs font-bold">ENTER</kbd>
                            </span>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'search'" x-transition:enter.duration.300ms x-cloak>
                    <div class="space-y-6">
                        {{-- SEARCH BAR & LIST MEMBER --}}
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" wire:model.live="search"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl py-4 pl-12 pr-6 text-lg focus:bg-white transition-all focus:ring-2 focus:ring-pink-500 outline-none"
                                placeholder="Ketik nama member atau nomor HP...">

                            @if ($search)
                                <button wire:click="$set('search', '')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-rose-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            @endif
                        </div>

                        {{-- HASIL PENCARIAN MEMBER --}}
                        <div
                            class="divide-y divide-slate-100 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                            @forelse ($dataMember as $item)
                                {{-- Ubah <a> menjadi div/button dengan wire:click --}}
                                <button wire:click="selectMember({{ $item->id }})"
                                    class="w-full text-left py-4 px-4 flex items-center justify-between group hover:bg-slate-50 transition-all cursor-pointer">
                                    <div class="flex items-center gap-4">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($item->name) }}&background=random"
                                            class="w-12 h-12 rounded-full shadow-sm">
                                        <div>
                                            <p class="font-bold text-slate-800">{{ $item->name }}</p>
                                            <p class="text-xs text-slate-500">ID: <span
                                                    class="font-mono text-pink-500">{{ $item->id_voucher }}</span></p>
                                        </div>
                                    </div>
                                    <span
                                        class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold group-hover:bg-pink-100 group-hover:text-pink-600 transition-all">
                                        Pilih
                                    </span>
                                </button>
                            @empty
                                @if ($search)
                                    <div class="p-6 text-center text-slate-400 italic">Member tidak ditemukan.</div>
                                @endif
                            @endforelse
                        </div>

                        {{-- MODAL POPUP TRANSAKSI --}}
                        <template x-teleport="body">
                            <div x-show="showModal" x-cloak x-data="{
                                nominalTukar: @entangle('nominalTukar').live
                            }"
                                class="fixed inset-0 z-[999] flex items-center justify-center p-4 sm:p-6">

                                {{-- Backdrop --}}
                                <div x-show="showModal" x-transition.opacity @click="showModal = false"
                                    class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

                                {{-- Konten Modal (Landscape Layout) --}}
                                <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    class="relative w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">

                                    @if ($selectedMember)

                                        {{-- HEADER (Tombol Close Fixed di Pojok Kanan Atas) --}}
                                        <div class="absolute top-4 right-4 z-50">
                                            <button @click="showModal = false"
                                                class="p-2 bg-white/80 hover:bg-rose-50 text-slate-400 hover:text-rose-500 rounded-full transition-all shadow-sm backdrop-blur-sm">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>

                                        {{-- GRID LAYOUT (Kiri & Kanan) --}}
                                        <div class="grid grid-cols-1 lg:grid-cols-5 h-full overflow-hidden">

                                            {{-- KOLOM KIRI: INFO MEMBER & SALDO (Lebar 2/5) --}}
                                            <div
                                                class="lg:col-span-2 bg-slate-50 p-8 flex flex-col justify-between border-r border-slate-100 overflow-y-auto">
                                                <div>
                                                    {{-- Profil Singkat --}}
                                                    <div class="flex items-center gap-4 mb-8">
                                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($selectedMember->name) }}&background=random"
                                                            class="w-16 h-16 rounded-full shadow-md ring-4 ring-white">
                                                        <div>
                                                            <h3 class="text-xl font-bold text-slate-800 leading-tight">
                                                                {{ $selectedMember->name }}</h3>
                                                            <p class="text-sm text-slate-500 mb-1">
                                                                {{ $selectedMember->email }}</p>
                                                            <span
                                                                class="inline-flex px-2 py-1 bg-slate-200 text-slate-600 text-[10px] font-bold rounded uppercase tracking-wider">
                                                                {{ $selectedMember->role ?? 'Member' }}
                                                            </span>
                                                        </div>
                                                    </div>

                                                    {{-- Kartu Total Saldo --}}
                                                    <div class="bg-gradient-to-r from-rose-500 to-rose-600 rounded-2xl p-5 text-white shadow-lg shadow-pink-500/20"
                                                        {{-- Inisialisasi saldo awal dari PHP ke variabel Alpine 'totalSaldo' --}} x-data="{
                                                            totalSaldo: {{ $selectedMember->vouchers->sum('pivot.saldo') }},
                                                            formatRupiah(angka) {
                                                                return new Intl.NumberFormat('id-ID').format(angka);
                                                            }
                                                        }">

                                                        <p class="text-pink-100 text-xs font-bold uppercase mb-1">Total
                                                            Aset Saldo</p>

                                                        <h2
                                                            class="text-3xl font-black tracking-tight flex items-center gap-1">
                                                            <span>Rp</span>

                                                            {{-- LOGIKA UTAMA: Tampilkan (Total Awal - Input) --}}
                                                            <span
                                                                x-text="formatRupiah(totalSaldo - (nominalTukar || 0))">
                                                                {{-- Fallback jika JS belum load --}}
                                                                {{ number_format($selectedMember->vouchers->sum('pivot.saldo'), 0, ',', '.') }}
                                                            </span>
                                                        </h2>

                                                        {{-- Opsional: Indikator visual jika saldo minus --}}
                                                        <p x-show="(totalSaldo - nominalTukar) < 0"
                                                            class="text-[10px] bg-white/20 px-2 py-1 rounded inline-block mt-2 font-bold text-white animate-pulse">
                                                            ⚠️ Saldo Tidak Cukup
                                                        </p>
                                                    </div>
                                                </div>

                                                {{-- Footer Info Kiri --}}
                                                <div class="text-xs text-slate-400 text-center mt-4">
                                                    Pastikan identitas member sesuai sebelum memproses transaksi.
                                                </div>
                                            </div>

                                            {{-- KOLOM KANAN: FORM TRANSAKSI (Lebar 3/5) --}}
                                            <div
                                                class="lg:col-span-3 p-8 flex flex-col h-full overflow-y-auto bg-white">
                                                <h3
                                                    class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                                                    <svg class="w-5 h-5 text-pink-500" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                                    </svg>
                                                    Detail Transaksi
                                                </h3>

                                                <div class="space-y-6 flex-1">
                                                    {{-- Pilihan Voucher (Scrollable jika banyak) --}}
                                                    <div>
                                                        <label
                                                            class="block text-sm font-bold text-slate-700 mb-3">Pilih
                                                            Sumber Dana</label>
                                                        <div
                                                            class="space-y-3 max-h-[200px] overflow-y-auto pr-2 custom-scrollbar">
                                                            @forelse($selectedMember->vouchers as $voucher)
                                                                <label
                                                                    class="group relative flex items-center justify-between p-4 border rounded-2xl cursor-pointer transition-all {{ $selectedVoucherId == $voucher->id ? 'border-rose-500 bg-pink-50/50 shadow-sm' : 'border-slate-200 hover:border-pink-300 hover:bg-slate-50' }}">
                                                                    <div class="flex items-center gap-4">
                                                                        <div
                                                                            class="relative flex items-center justify-center">
                                                                            <input type="radio"
                                                                                wire:model.live="selectedVoucherId"
                                                                                value="{{ $voucher->id }}"
                                                                                class="peer appearance-none w-5 h-5 border-2 border-slate-300 rounded-full checked:border-pink-500 checked:bg-pink-500 transition-all">
                                                                            <div
                                                                                class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-0 peer-checked:opacity-100">
                                                                                <svg class="w-3 h-3 text-white"
                                                                                    fill="none"
                                                                                    stroke="currentColor"
                                                                                    viewBox="0 0 24 24">
                                                                                    <path stroke-linecap="round"
                                                                                        stroke-linejoin="round"
                                                                                        stroke-width="3"
                                                                                        d="M5 13l4 4L19 7" />
                                                                                </svg>
                                                                            </div>
                                                                        </div>
                                                                        <div>
                                                                            <p
                                                                                class="font-bold text-slate-800 group-hover:text-pink-700 transition-colors">
                                                                                {{ $voucher->name_voucher }}</p>
                                                                            <p class="text-xs text-slate-500">Exp:
                                                                                {{ \Carbon\Carbon::parse($voucher->tenggat_voucher)->format('d M Y') }}
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="text-right">
                                                                        <p
                                                                            class="text-[10px] text-slate-400 uppercase tracking-wide">
                                                                            Sisa Saldo</p>
                                                                        <p class="font-bold text-emerald-600 text-lg">
                                                                            Rp
                                                                            {{ number_format($voucher->pivot->saldo, 0, ',', '.') }}
                                                                        </p>
                                                                    </div>
                                                                </label>
                                                            @empty
                                                                <div
                                                                    class="p-6 bg-slate-50 border border-dashed border-slate-300 rounded-2xl text-center">
                                                                    <p class="text-slate-500 italic text-sm">Member ini
                                                                        tidak memiliki voucher aktif.</p>
                                                                </div>
                                                            @endforelse
                                                        </div>
                                                        @error('selectedVoucherId')
                                                            <span
                                                                class="text-rose-500 text-xs mt-2 block font-bold flex items-center gap-1"><svg
                                                                    class="w-3 h-3" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg> {{ $message }}</span>
                                                        @enderror
                                                    </div>

                                                    {{-- Input Nominal --}}
                                                    <div>
                                                        <label
                                                            class="block text-sm font-bold text-slate-700 mb-3">Nominal
                                                            Penukaran</label>
                                                        <div class="relative group">
                                                            <span
                                                                class="absolute inset-y-0 left-0 pl-5 flex items-center font-bold text-slate-400 group-focus-within:text-pink-500 transition-colors text-lg">Rp</span>
                                                            <input type="number" wire:model="nominalTukar"
                                                                class="w-full pl-14 pr-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl font-bold text-2xl text-slate-800 focus:bg-white focus:ring-4 focus:ring-pink-500/10 focus:border-pink-500 outline-none transition-all placeholder:text-slate-300"
                                                                placeholder="0">
                                                        </div>
                                                        @error('nominalTukar')
                                                            <span
                                                                class="text-rose-500 text-xs mt-2 block font-bold flex items-center gap-1"><svg
                                                                    class="w-3 h-3" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg> {{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                {{-- Tombol Aksi (Fixed at Bottom Right if needed, or just flow) --}}
                                                <div class="mt-8 pt-6 border-t border-slate-100">
                                                    <button wire:click="processTransaction"
                                                        class="w-full py-4 bg-pink-600 text-white rounded-2xl font-bold text-lg shadow-lg shadow-pink-600/20 hover:bg-pink-700 hover:shadow-xl hover:-translate-y-0.5 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none flex items-center justify-center gap-2"
                                                        {{ !$selectedVoucherId ? 'disabled' : '' }}>
                                                        <span>Proses Transaksi</span>
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>

                                        </div>
                                    @endif
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div
                class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl p-6 text-white shadow-lg relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
                <h4 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Ringkasan Kuota</h4>
                <div class="space-y-4">
                    <div class="flex justify-between items-end">
                        <div>
                            <p class="text-xs text-slate-400">Total Voucher Keluar</p>
                            <p class="text-2xl font-bold">1,240 <span
                                    class="text-xs font-normal text-slate-500">pcs</span></p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-emerald-400 font-bold">+12%</p>
                            <p class="text-[10px] text-slate-500 uppercase">Minggu Ini</p>
                        </div>
                    </div>
                    <div class="h-2 bg-slate-700 rounded-full overflow-hidden">
                        <div class="h-full bg-pink-600 w-3/4 rounded-full"></div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                <h4 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-pink-600 rounded-full"></span>
                    Voucher Aktif
                </h4>
                @foreach ($vouchers as $item)
                    <div class="space-y-3">
                        <div
                            class="p-3 border-2 border-dashed border-slate-100 rounded-2xl group hover:border-pink-200 transition-all cursor-pointer">
                            <p class="text-xs font-bold text-pink-600 uppercase">{{ $item->name_voucher }}</p>
                            <p class="text-sm font-bold text-slate-800">Nominal : {{ $item->nominal }}</p>
                            <p class="text-[10px] text-slate-400 mt-1 italic">Tenggat
                                {{ \Carbon\Carbon::parse($item->tenggat_voucher)->format('d M Y') }}</p>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
</div>
