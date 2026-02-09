<div class="space-y-8" x-data="{
    openModal: false,
    editMode: false,
    showDeleteModal: false,
    deleteId: null
}">
    <x-slot name="title">Manajemen Voucher & Promo</x-slot>
    @if (session()->has('success'))
        <div class="mb-4 p-3 bg-emerald-50 text-emerald-600 text-sm font-bold rounded-xl flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-4 p-3 bg-rose-50 text-rose-600 text-sm font-bold rounded-xl flex items-center gap-2">
            {{-- Ikon X (Silang) --}}
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            {{ session('error') }}
        </div>
    @endif
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-8">


        {{-- BAGIAN KIRI: STATISTIK COUNT (Lebar 2 Kolom di Desktop) --}}
        <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">

            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Member</p>
                        <h3 class="text-2xl font-black text-slate-800">{{ $memberTotal }}</h3>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Karyawan</p>
                        <h3 class="text-2xl font-black text-slate-800">{{ $totalKaryawan }}</h3>
                    </div>
                </div>
            </div>

            <div
                class="sm:col-span-2 bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Voucher Beredar</p>
                            <h3 class="text-2xl font-black text-slate-800">{{ $totalVoucher }}</h3>
                        </div>
                    </div>
                    {{-- Indikator Persentase (Opsional) --}}
                    <div class="text-right hidden sm:block">
                        <span
                            class="px-2 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-lg">Aktif</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- BAGIAN KANAN: STATISTIK KEUANGAN (Lebar 2 Kolom di Desktop) --}}
        <div class="lg:col-span-2 grid grid-cols-1 gap-6">

            <div
                class="bg-gradient-to-br from-slate-800 to-slate-900 p-6 rounded-3xl shadow-xl text-white relative overflow-hidden">
                {{-- Hiasan Background --}}
                <div class="absolute right-0 top-0 w-32 h-32 bg-white/5 rounded-full -mr-10 -mt-10 blur-2xl"></div>

                <div class="relative z-10">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Anggaran Voucher</p>
                    <h3 class="text-3xl font-black tracking-tight flex items-baseline gap-1">
                        <span class="text-lg font-normal text-slate-400">Rp</span>
                        {{ $anggaran }}
                    </h3>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                <div class="flex justify-between items-end mb-2">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Dana Terpakai</p>
                        <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $useAmount }}</h3>
                    </div>
                    <div class="text-right">
                        <span
                            class="text-xs font-bold text-orange-600 bg-orange-50 px-2 py-1 rounded-lg">{{ $percentase }}%</span>
                    </div>
                </div>

                {{-- Progress Bar --}}
                <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                    <div class="bg-gradient-to-r from-orange-500 to-rose-500 h-3 rounded-full transition-all duration-1000 ease-out"
                        style="width: {{ $percentase }}%"></div>
                </div>
                <p class="text-[10px] text-slate-400 mt-3 text-right">
                    Dana tersisa: <span class="font-bold text-slate-600">Rp {{ $anggaran - $useAmount }}</span>
                    {{-- Tambahkan logika sisa dana disini jika ada --}}
                </p>
            </div>

        </div>
    </div>




    <div
        class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm flex flex-col lg:flex-row gap-4 justify-end lg:items-center">

        {{-- BAGIAN KIRI: SEARCH BAR --}}
        {{-- <div class="w-full lg:w-96">
            <div class="relative group">
                <span
                    class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-rose-500 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text" wire:model.live="search"
                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl py-3 pl-11 text-sm focus:ring-2 focus:ring-rose-500 focus:bg-white outline-none transition-all placeholder:text-slate-400"
                    placeholder="Cari nama voucher...">
            </div>
        </div> --}}

        {{-- BAGIAN KANAN: TOMBOL AKSI --}}
        {{-- Menggunakan Grid yang responsif: 2 kolom di HP, 4 kolom di Tablet/Desktop --}}
        <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-3">

            {{-- Tombol: Categories --}}
            <a href="{{ route('categories') }}" wire:navigate
                class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-bold hover:border-orange-500 hover:text-orange-600 transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                <span class="hidden sm:inline">Kategori</span>
                <span class="sm:hidden">Kategori</span>
            </a>

            {{-- Tombol: Print --}}
            <a href="" {{-- Tambahkan Route Print disini --}}
                class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-bold hover:border-blue-500 hover:text-blue-600 transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Print
            </a>

            {{-- Tombol: Trash --}}
            <a href="{{ route('evoucher-deleted') }}" wire:navigate
                class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-bold hover:border-red-500 hover:text-red-600 hover:bg-red-50 transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Sampah
            </a>

            {{-- Tombol UTAMA: Buat Baru --}}
            {{-- Menggunakan col-span-2 di mobile agar tombol utama terlihat lebar penuh jika ganjil --}}
            <a href="{{ route('vouchers.create') }}" wire:navigate
                class="col-span-2 sm:col-span-1 px-6 py-2.5 bg-rose-600 text-white rounded-xl text-sm font-bold hover:bg-rose-700 shadow-lg shadow-rose-600/20 transition-all active:scale-95 flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Buat Voucher
            </a>

        </div>
    </div>


    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-[10px] uppercase tracking-[0.15em] font-black">
                        <th class="px-6 py-4">Nama Voucher</th>
                        <th class="px-6 py-4">Nominal</th>
                        <th class="px-6 py-4">Total Pengguna</th>
                        <th class="px-6 py-4">Total Nominal</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Dibuat</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($vouchers as $v)
                        <tr class="hover:bg-slate-50/30 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span
                                        class="font-bold text-slate-800 tracking-tight">{{ $v->name_voucher }}</span>
                                    <span class="text-[10px] font-mono text-pink-500 uppercase">CODE:
                                        {{ $v->id }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center text-center gap-2">

                                    <span class="text-xs font-bold text-slate-600">{{ $v->total_users }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-700">Rp
                                {{ number_format($v->nominal, 0, ',', '.') }}</td>

                            <td class="px-6 py-4 font-bold text-slate-700">Rp
                                {{ number_format($v->totalVoucher, 0, ',', '.') }}</td>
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
</div>
