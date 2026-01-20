<div class="space-y-8" x-data="{
    openModal: false,
    editMode: false,
    showDeleteModal: false,
    deleteId: null
}">
    <x-slot name="title">Manajemen Voucher & Promo</x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Voucher -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-pink-50 text-rose-600 rounded-2xl flex items-center justify-center">
                    <!-- icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5.121 17.804A9 9 0 1118.88 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>

                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Member</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $memberTotal }}</h3>
                </div>
            </div>
        </div>

        <!-- Member -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Voucher</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $totalVoucher }}</h3>
                </div>
            </div>
        </div>

        <!-- Sisa Anggaran -->
        <div class="bg-slate-900 p-6 rounded-3xl shadow-xl text-white">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">
                Anggaran Digunakan
            </p>
            <h3 class="text-2xl font-extrabold mt-1">{{ $useAmount }}</h3>

            <div class="mt-4 h-2 bg-slate-800 rounded-full">
                <div class="h-full bg-orange-600 rounded-full" style="width:85%"></div>
            </div>
            <p class="text-xs text-orange-500 mt-2 font-bold">85% Terdistribusi</p>
        </div>

        <!-- Total Anggaran -->
        <div class="bg-slate-900 p-6 rounded-3xl shadow-xl text-white">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">
                Total Anggaran Voucher
            </p>
            <h3 class="text-2xl font-extrabold mt-1">Rp {{ $anggaran }}</h3>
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


        </div>

        <a href="{{ route('categories') }}" wire:navigate
            class="w-full lg:w-auto px-6 py-2.5 bg-orange-500 text-white rounded-xl font-bold hover:bg-orange-700 transition-all shadow-lg shadow-pink-600/20 flex items-center justify-center gap-1">
            {{-- <x-icon name="plus" class="w-5 h-5" /> --}}
            Categories Setting
        </a>
        <a href="" wire:navigate
            class="w-full lg:w-auto px-6 py-2.5 bg-rose-600 text-white rounded-xl font-bold hover:bg-rose-700 transition-all shadow-lg shadow-pink-600/20 flex items-center justify-center gap-1">
            {{-- <x-icon name="plus" class="w-5 h-5" /> --}}
            Print
        </a>
        <a href="" wire:navigate
            class="w-full lg:w-auto px-6 py-2.5 bg-orange-300 text-white rounded-xl font-bold hover:bg-orange-700 transition-all shadow-lg shadow-pink-600/20 flex items-center justify-center gap-1">
            {{-- <x-icon name="plus" class="w-5 h-5" /> --}}
            Trash
        </a>
        <a href="{{ route('vouchers.create') }}" wire:navigate
            class="w-full lg:w-auto px-6 py-2.5 bg-rose-600 text-white rounded-xl font-bold hover:bg-rose-700 transition-all shadow-lg shadow-pink-600/20 flex items-center justify-center gap-1">
            {{-- <x-icon name="plus" class="w-5 h-5" /> --}}
            Buat Voucher Baru
        </a>
    </div>

    {{-- notif --}}
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="mb-4 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl shadow-sm">

            <div class="flex-shrink-0 w-8 h-8 bg-emerald-500 text-white rounded-full flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <div class="flex-1">
                <p class="text-sm font-bold text-emerald-900">Berhasil!</p>
                <p class="text-xs text-emerald-700">{{ session('success') }}</p>
            </div>

            <button @click="show = false" class="text-emerald-400 hover:text-emerald-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif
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
                    @forelse($vouchers as $v)
                        <tr class="hover:bg-slate-50/30 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-bold text-slate-800 tracking-tight">{{ $v->name_voucher }}</span>
                                    <span class="text-[10px] font-mono text-pink-500 uppercase">CODE:
                                        {{ $v->id }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-700">Rp
                                {{ number_format($v->nominal, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-1.5 bg-slate-100 rounded-full w-20 overflow-hidden">
                                        <div class="h-full bg-indigo-500"
                                            style="width: {{ ($v->total_users / $v->total_users) * 100 }}%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-slate-600">{{ $v->total_users }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[10px] font-black uppercase">{{ $v->categories }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span
                                        class="text-slate-700 font-medium">{{ \Carbon\Carbon::parse($v->tenggat_voucher)->format('d M Y') }}</span>
                                    <span
                                        class="text-[10px] {{ \Carbon\Carbon::parse($v->tenggat_voucher)->isPast() ? 'text-rose-500' : 'text-emerald-500' }} font-bold">
                                        {{ \Carbon\Carbon::parse($v->tenggat_voucher)->isPast() ? 'Expired' : 'Aktif' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('evoucher.manage', $v->id) }}" wire:navigate
                                        class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all cursor-pointer">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                    <button @click="deleteId = {{ $v->id }}; showDeleteModal = true"
                                        class="p-2 text-slate-400 cursor-pointer hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all"
                                        title="Hapus User">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- deletemodal --}}
        <template x-teleport="body">
            <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4">

                {{-- Backdrop Blur (Latar Belakang Gelap) --}}
                <div x-show="showDeleteModal" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0" @click="showDeleteModal = false"
                    class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

                {{-- Konten Modal --}}
                <div x-show="showDeleteModal"
                    x-transition:enter="transition ease-out duration-300 cubic-bezier(0.34, 1.56, 0.64, 1)"
                    x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90"
                    class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl p-6 text-center overflow-hidden">

                    {{-- Hiasan Background Merah Pudar --}}
                    <div
                        class="absolute top-0 left-1/2 -translate-x-1/2 -mt-10 w-32 h-32 bg-rose-50 rounded-full blur-3xl opacity-60 pointer-events-none">
                    </div>

                    {{-- Ikon Warning Berdenyut --}}
                    <div
                        class="relative mx-auto w-20 h-20 bg-rose-50 rounded-full flex items-center justify-center mb-5">
                        <div
                            class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center animate-pulse">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                    </div>

                    {{-- Teks Konfirmasi --}}
                    <h3 class="text-xl font-black text-slate-800 mb-2">Hapus Voucher Ini?</h3>
                    <p class="text-sm text-slate-500 leading-relaxed mb-8">
                        Data Voucher ini akan terhapus permanent
                    </p>

                    {{-- Tombol Aksi --}}
                    <div class="grid grid-cols-2 gap-3">
                        {{-- Tombol Batal --}}
                        <button @click="showDeleteModal = false"
                            class="py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold transition-colors">
                            Batal
                        </button>

                        {{-- Tombol Hapus (Panggil Livewire) --}}
                        {{-- Perhatikan: $wire.delete(deleteId) mengirim ID dari Alpine ke PHP --}}
                        <button @click="$wire.delete(deleteId); showDeleteModal = false"
                            class="flex items-center justify-center cursor-pointer gap-2 py-3 px-4 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold shadow-lg shadow-rose-600/20 transition-all active:scale-95">
                            <span>Hapus</span>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>
    {{-- alert --}}
    {{-- Container Notifikasi (Fixed di Pojok Kanan Atas) --}}
    <div class="fixed top-5 right-5 z-[99999] flex flex-col gap-3 pointer-events-none">

        {{-- 1. ALERT SUKSES --}}
        @if (session()->has('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" {{-- Hilang dalam 4 detik --}}
                x-transition:enter="transform ease-out duration-300 transition"
                x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
                x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="pointer-events-auto w-full max-w-sm overflow-hidden bg-white rounded-xl border-l-4 border-emerald-500 shadow-lg ring-1 ring-black/5">

                <div class="p-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            {{-- Icon Check --}}
                            <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-3 w-0 flex-1 pt-0.5">
                            <p class="text-sm font-bold text-slate-900">Berhasil!</p>
                            <p class="mt-1 text-sm text-slate-500">{{ session('success') }}</p>
                        </div>
                        <div class="ml-4 flex flex-shrink-0">
                            <button @click="show = false"
                                class="inline-flex rounded-md bg-white text-slate-400 hover:text-slate-500 focus:outline-none">
                                <span class="sr-only">Close</span>
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path
                                        d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- 2. ALERT ERROR --}}
        @if (session()->has('error'))
            <div x-data="{ show: true }" x-show="show" {{-- Error biasanya butuh waktu lebih lama untuk dibaca, misal 6 detik --}} x-init="setTimeout(() => show = false, 6000)"
                x-transition:enter="transform ease-out duration-300 transition"
                x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
                x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="pointer-events-auto w-full max-w-sm overflow-hidden bg-white rounded-xl border-l-4 border-rose-500 shadow-lg ring-1 ring-black/5">

                <div class="p-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            {{-- Icon X --}}
                            <svg class="h-6 w-6 text-rose-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                        </div>
                        <div class="ml-3 w-0 flex-1 pt-0.5">
                            <p class="text-sm font-bold text-slate-900">Gagal</p>
                            <p class="mt-1 text-sm text-slate-500">{{ session('error') }}</p>
                        </div>
                        <div class="ml-4 flex flex-shrink-0">
                            <button @click="show = false"
                                class="inline-flex rounded-md bg-white text-slate-400 hover:text-slate-500 focus:outline-none">
                                <span class="sr-only">Close</span>
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path
                                        d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>
