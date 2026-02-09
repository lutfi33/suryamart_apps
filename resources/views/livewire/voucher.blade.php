<div x-data="{ activeTab: 'scan', showModal: @entangle('showModal') }" class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Input Voucher Member</h2>
            <p class="text-sm text-slate-500 mt-1">Pilih metode identifikasi member untuk memberikan voucher.</p>
        </div>

        <div class="flex bg-slate-200/50 p-1 rounded-xl w-fit">
            <button @click="activeTab = 'scan'"
                :class="activeTab === 'scan' ? 'bg-white text-rose-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-bold transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
                Scan Kartu
            </button>
            <button @click="activeTab = 'search'"
                :class="activeTab === 'search' ? 'bg-white text-rose-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-bold transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Cari Nama
            </button>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl shadow-sm mb-4 flex justify-between items-center"
            x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <p class="font-bold">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-emerald-500 hover:text-emerald-800">&times;</button>
        </div>
    @endif


    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100 min-h-[400px]">

                <div x-show="activeTab === 'scan'" x-transition:enter.duration.300ms>
                    <div class="max-w-md mx-auto text-center space-y-6 py-10">

                        {{-- Ikon Scanner (Ada Loading Indicator) --}}
                        <div
                            class="w-32 h-32 bg-rose-50 text-rose-600 rounded-full flex items-center justify-center mx-auto ring-8 ring-rose-50/50 relative">

                            {{-- Tampil saat diam --}}
                            <svg wire:loading.remove wire:target="handleScan" class="w-16 h-16 animate-pulse"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>

                            {{-- Tampil saat memproses scan --}}
                            <svg wire:loading wire:target="handleScan" class="w-16 h-16 animate-spin"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-xl font-bold text-slate-800">Siap Melakukan Scan</h3>
                            <p class="text-slate-500 mt-2">Tempelkan kartu member pada scanner atau masukkan ID kartu
                                secara manual.</p>

                            {{-- Menampilkan Error jika Scan Gagal --}}
                            @if (session()->has('error'))
                                <div
                                    class="mt-4 text-rose-600 font-bold bg-rose-50 p-3 rounded-xl text-sm animate-bounce flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ session('error') }}
                                </div>
                            @endif
                        </div>

                        <div class="relative group">
                            <input type="text" wire:model="scanInput" wire:keydown.enter="handleScan"
                                x-effect="if(activeTab === 'scan') $el.focus()" autofocus
                                class="w-full bg-slate-100 border-2 border-transparent focus:bg-white focus:border-rose-500 rounded-2xl py-4 px-6 text-center text-2xl font-mono tracking-[0.2em] transition-all outline-none text-slate-800 font-bold placeholder:tracking-normal placeholder:font-sans"
                                placeholder="Scan Kartu...">

                            <span
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-rose-500 transition-colors">
                                <kbd
                                    class="px-2 py-1 bg-white rounded border border-slate-200 shadow-sm text-xs font-bold">ENTER</kbd>
                            </span>
                        </div>

                        {{-- Instruksi Tambahan (Opsional) --}}
                        <p class="text-xs text-slate-400">Pastikan kursor berkedip di kolom input sebelum scan.</p>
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
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl py-4 pl-12 pr-6 text-lg focus:bg-white transition-all focus:ring-2 focus:ring-rose-500 outline-none"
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
                                                    class="font-mono text-rose-500">{{ $item->id_voucher }}</span></p>
                                        </div>
                                    </div>
                                    <span
                                        class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold group-hover:bg-rose-100 group-hover:text-rose-600 transition-all">
                                        Pilih
                                    </span>
                                </button>
                            @empty
                                @if ($search)
                                    <div class="p-6 text-center text-slate-400 italic">Member tidak ditemukan.</div>
                                @endif
                            @endforelse
                        </div>


                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div
                class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl p-6 text-white shadow-lg relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
                <h4 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Penggunaan Voucher</h4>
                <div class="space-y-4">
                    <div class="flex justify-between items-end">
                        <div>
                            <p class="text-xs text-slate-400">Total Voucher Keluar</p>
                            <p class="text-2xl font-bold">Rp{{ number_format($nowTransaction, 0, ',', '.') }} <span
                                    class="text-xs font-normal text-slate-500">-</span></p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-emerald-400 font-bold">{{ \Carbon\Carbon::now()->format('d M Y') }}
                            </p>
                            <p class="text-[10px] text-slate-500 uppercase">Hari Ini</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                <h4 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-rose-600 rounded-full"></span>
                    Voucher Aktif
                </h4>
                @foreach ($vouchers as $item)
                    <div class="space-y-3">
                        <div
                            class="p-3 border-2 border-dashed border-slate-100 rounded-2xl group hover:border-rose-200 transition-all cursor-pointer">
                            <p class="text-xs font-bold text-rose-600 uppercase">{{ $item->name_voucher }}</p>
                            <p class="text-sm font-bold text-slate-800">Nominal : {{ $item->nominal }}</p>
                            <p class="text-[10px] text-slate-400 mt-1 italic">Aktif
                                {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</p>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>


        <template x-teleport="body">
            <div x-show="showModal" x-cloak x-data="{
                nominalTukar: @entangle('nominalTukar').live
            }" class="fixed inset-0 z-[9999] overflow-y-auto"
                aria-labelledby="modal-title" role="dialog" aria-modal="true">

                <div class="flex items-center justify-center min-h-screen px-4 text-center sm:p-0">

                    {{-- 1. BACKDROP (Latar Gelap) --}}
                    <div x-show="showModal" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                        x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0" @click="showModal = false"
                        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true">
                    </div>

                    {{-- 2. KONTEN MODAL --}}
                    <div x-show="showModal" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        {{-- PERBAIKAN 1: Tambahkan min-h agar tidak collapse saat loading --}}
                        class="relative inline-block w-full max-w-5xl overflow-hidden text-left align-bottom transition-all transform bg-white shadow-2xl rounded-3xl sm:my-8 sm:align-middle min-h-[300px]">

                        {{-- TOMBOL CLOSE (Selalu Muncul) --}}
                        <div class="absolute top-4 right-4 z-50">
                            <button @click="showModal = false"
                                class="p-2 bg-white/80 hover:bg-rose-50 text-slate-400 hover:text-rose-500 rounded-full transition-all shadow-sm backdrop-blur-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        {{-- LOADING STATE (Muncul saat proses handleScan/selectMember berjalan) --}}
                        <div wire:loading.flex wire:target="handleScan, selectMember"
                            class="absolute inset-0 z-40 bg-white flex-col items-center justify-center gap-3">
                            <svg class="w-10 h-10 text-rose-600 animate-spin" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            <p class="text-sm font-bold text-slate-500 animate-pulse">Mengambil Data Member...</p>
                        </div>

                        {{-- ISI KONTEN (Hanya muncul jika user sudah ada) --}}
                        @if ($selectedMember)
                            <div class="grid grid-cols-1 lg:grid-cols-5 h-full">

                                {{-- KOLOM KIRI --}}
                                <div
                                    class="lg:col-span-2 bg-slate-50 p-8 flex flex-col justify-between border-r border-slate-100">
                                    <div>
                                        <div class="flex items-center gap-4 mb-8">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($selectedMember->name) }}&background=random"
                                                class="w-16 h-16 rounded-full shadow-md ring-4 ring-white">
                                            <div>
                                                <h3 class="text-xl font-bold text-slate-800 leading-tight capitalize">
                                                    {{ $selectedMember->name }}</h3>
                                                <p class="text-sm text-slate-500 mb-1">{{ $selectedMember->email }}
                                                </p>
                                                <span
                                                    class="inline-flex px-2 py-1 bg-slate-200 text-slate-600 text-[10px] font-bold rounded uppercase tracking-wider">
                                                    {{ $selectedMember->role ?? 'Member' }}
                                                </span>
                                            </div>
                                        </div>

                                        {{-- Kartu Saldo --}}
                                        <div class="bg-gradient-to-r from-rose-500 to-rose-900 rounded-2xl p-5 text-white shadow-lg shadow-rose-500/20"
                                            x-data="{
                                                totalSaldo: {{ $saldo }},
                                                formatRupiah(angka) { return new Intl.NumberFormat('id-ID').format(angka); }
                                            }">
                                            <p class="text-rose-100 text-xs font-bold uppercase mb-1">Total Aset Saldo
                                            </p>
                                            <h2 class="text-3xl font-black tracking-tight flex items-center gap-1">
                                                <span>Rp</span>
                                                <span x-text="formatRupiah(totalSaldo - (nominalTukar || 0))">
                                                    {{ number_format($selectedMember->vouchers->sum('pivot.saldo'), 0, ',', '.') }}
                                                </span>
                                            </h2>
                                            <p x-show="(totalSaldo - nominalTukar) < 0"
                                                class="text-[10px] bg-white/20 px-2 py-1 rounded inline-block mt-2 font-bold text-white animate-pulse">
                                                ⚠️ Saldo Tidak Cukup
                                            </p>
                                        </div>
                                    </div>

                                    <div class="text-xs text-slate-400 text-center mt-4">
                                        Pastikan identitas member sesuai sebelum memproses transaksi.
                                    </div>
                                </div>

                                {{-- KOLOM KANAN --}}
                                <div class="lg:col-span-3 p-8 flex flex-col h-full bg-white">
                                    <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                                        <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        Detail Transaksi
                                    </h3>

                                    <div class="space-y-6 flex-1">
                                        {{-- data diri --}}
                                        <div class="space-y-6">
                                            {{-- Label Header --}}
                                            <label
                                                class="block text-sm font-bold text-slate-700 mb-3 flex items-center gap-2">
                                                <svg class="w-4 h-4 text-rose-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                Data Penerima
                                            </label>

                                            {{-- Card Data Diri --}}
                                            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-5 space-y-4">
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    {{-- Baris 1: Nama Lengkap --}}
                                                    <div class="flex items-start gap-4">
                                                        <div
                                                            class="mt-1 p-2 bg-white text-slate-400 rounded-xl shadow-sm">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0c0 .884-.356 1.763-1 2.438-.644.675-1.55.932-2.305 1.055C4.745 8.59 2 8.34 2 8" />
                                                            </svg>
                                                        </div>
                                                        <div class="flex-1">
                                                            <p
                                                                class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">
                                                                Nama Lengkap</p>
                                                            <p class="font-bold text-slate-800 text-lg">
                                                                {{ $selectedMember->name }}</p>
                                                        </div>
                                                    </div>
                                                    {{-- Baris 2 role --}}
                                                    <div class="flex items-start gap-4">
                                                        <div
                                                            class="mt-1 p-2 bg-white text-slate-400 rounded-xl shadow-sm">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0c0 .884-.356 1.763-1 2.438-.644.675-1.55.932-2.305 1.055C4.745 8.59 2 8.34 2 8" />
                                                            </svg>
                                                        </div>
                                                        <div class="flex-1">
                                                            <p
                                                                class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">
                                                                Role</p>
                                                            <p class="font-mono text-slate-800 text-sm">
                                                                {{ $selectedMember->categories }}</p>
                                                        </div>
                                                    </div>
                                                </div>


                                                {{-- Divider Tipis --}}
                                                <div class="h-px bg-slate-200/60 w-full"></div>

                                                {{-- Baris 2: Email & Kontak (Grid) --}}
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                                    {{-- Email --}}
                                                    <div class="flex items-center gap-3">
                                                        <div
                                                            class="p-1.5 bg-white text-slate-400 rounded-lg shadow-sm">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                            </svg>
                                                        </div>
                                                        <div class="overflow-hidden">
                                                            <p class="text-[10px] uppercase font-bold text-slate-400">
                                                                Email</p>
                                                            <p class="font-medium text-slate-700 text-sm truncate"
                                                                title="{{ $selectedMember->email }}">
                                                                {{ $selectedMember->email }}
                                                            </p>
                                                        </div>
                                                    </div>

                                                    {{-- No Telepon --}}
                                                    <div class="flex items-center gap-3">
                                                        <div
                                                            class="p-1.5 bg-white text-slate-400 rounded-lg shadow-sm">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                            </svg>
                                                        </div>
                                                        <div>
                                                            <p class="text-[10px] uppercase font-bold text-slate-400">
                                                                WhatsApp / Telp</p>
                                                            <p class="font-medium text-slate-700 text-sm font-mono">
                                                                {{-- Format No HP jika perlu, misal pakai Helper --}}
                                                                {{ $selectedMember->contact ?? '-' }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Input Nominal --}}
                                        <div>
                                            <label class="block text-sm font-bold text-slate-700 mb-3">Nominal
                                                Penukaran</label>
                                            <div class="relative group">
                                                <span
                                                    class="absolute inset-y-0 left-0 pl-5 flex items-center font-bold text-slate-400 group-focus-within:text-rose-500 transition-colors text-lg">Rp</span>
                                                <input type="number" wire:model="nominalTukar"
                                                    class="w-full pl-14 pr-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl font-bold text-2xl text-slate-800 focus:bg-white focus:ring-4 focus:ring-rose-500/10 focus:border-rose-500 outline-none transition-all placeholder:text-slate-300"
                                                    placeholder="0">
                                            </div>
                                            @error('nominalTukar')
                                                <span
                                                    class="text-rose-500 text-xs mt-2 block font-bold">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div
                                            class="mt-8 pt-6 border-t border-slate-100 flex flex-col sm:flex-row gap-4">

                                            {{-- Tombol 1: Proses Transaksi --}}
                                            <button wire:click="processTransaction" wire:loading.attr="disabled"
                                                class="flex-1 py-4 bg-orange-600 text-white rounded-2xl font-bold text-lg shadow-lg shadow-orange-600/20 hover:bg-orange-700 hover:shadow-xl hover:-translate-y-0.5 transition-all active:scale-95 disabled:opacity-70 disabled:cursor-not-allowed disabled:transform-none flex items-center justify-center gap-2">

                                                {{-- Teks Normal --}}
                                                <span wire:loading.remove wire:target="processTransaction">Proses
                                                    Transaksi</span>

                                                {{-- Loading State --}}
                                                <span wire:loading wire:target="processTransaction"
                                                    class="flex items-center gap-2">
                                                    <svg class="animate-spin h-5 w-5"
                                                        xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12"
                                                            r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor"
                                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                        </path>
                                                    </svg>
                                                    Memproses...
                                                </span>
                                            </button>

                                            {{-- Tombol 2: Proses & Kirim WA --}}
                                            <button wire:click="prosesAndSend" wire:loading.attr="disabled"
                                                class="flex-1 py-4 bg-emerald-600 text-white rounded-2xl font-bold text-lg shadow-lg shadow-emerald-600/20 hover:bg-emerald-700 hover:shadow-xl hover:-translate-y-0.5 transition-all active:scale-95 disabled:opacity-70 disabled:cursor-not-allowed disabled:transform-none flex items-center justify-center gap-2">

                                                {{-- Teks Normal --}}
                                                <div wire:loading.remove wire:target="prosesAndSend"
                                                    class="flex items-center gap-2">
                                                    <span>Proses & Kirim WA</span>
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                                    </svg>
                                                </div>

                                                {{-- Loading State --}}
                                                <div wire:loading wire:target="prosesAndSend"
                                                    class="flex items-center gap-2">
                                                    <svg class="animate-spin h-5 w-5"
                                                        xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12"
                                                            r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor"
                                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                        </path>
                                                    </svg>
                                                    Mengirim...
                                                </div>
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @else
                            {{-- STATE ERROR (Jika Modal Terbuka tapi Data Kosong) --}}
                            <div class="p-12 text-center flex flex-col items-center justify-center h-full">
                                <div
                                    class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-4 text-slate-400">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-slate-800">Data Member Tidak Ditemukan</h3>
                                <p class="text-slate-500 mt-2">Terjadi kesalahan saat memuat data. Silakan coba scan
                                    ulang.</p>
                                <button @click="showModal = false"
                                    class="mt-6 px-6 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl transition-all">Tutup</button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>
