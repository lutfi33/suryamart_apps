<div class="space-y-6"x-data="{ openModal: false, openExcelModal: false, openDropdown: false, editMode: false, showDeleteModal: false, deleteId: null }" @close-modal.window="openModal = false"
    @close-excel-modal.window="openExcelModal = false">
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

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="relative w-full md:w-96">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input type="text" wire:model.live="search"
                class="block w-full bg-white border border-slate-200 rounded-xl py-2.5 pl-10 pr-10 text-sm focus:ring-1 focus:ring-rose-500 transition-all outline-none"
                placeholder="Cari ID, nama, atau kategori...">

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

        {{-- <div x-data="{ openDropdown: false }" class="relative flex text-left w-full md:w-auto">

            <button
                class="flex items-center justify-center gap-2 px-3 py-2.5 bg-orange-400 hover:bg-rose-700 text-white rounded-xl font-bold shadow-lg shadow-rose-600/20 transition-all active:scale-95 w-full me-3">
                Dat Terhapus
            </button>

            <button @click="openDropdown = !openDropdown" @click.away="openDropdown = false"
                class="flex items-center justify-center gap-2 px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold shadow-lg shadow-rose-600/20 transition-all active:scale-95 w-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Data</span>
                <svg class="w-4 h-4 transition-transform duration-200" :class="openDropdown ? 'rotate-180' : ''"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-show="openDropdown" x-cloak x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="absolute right-0 mt-2 w-56 origin-top-right bg-white border border-slate-100 rounded-2xl shadow-xl z-50 overflow-hidden focus:outline-none">

                <div class="p-2 space-y-1">
                    <button @click="openModal = true; editMode = false; openDropdown = false"
                        class="flex items-center cursor-pointer gap-3 w-full px-4 py-3 text-sm text-slate-700 hover:bg-rose-50 hover:text-rose-600 rounded-xl transition-colors group">
                        <svg class="w-5 h-5 text-slate-400 group-hover:text-rose-600" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <div class="text-left">
                            <p class="font-bold">Tambah Member</p>
                            <p class="text-[10px] text-slate-400">Input data satu per satu</p>
                        </div>
                    </button>

                    <button @click="openExcelModal = true; openDropdown = false"
                        class="flex items-center cursor-pointer gap-3 w-full px-4 py-3 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-xl transition-colors group">
                        <svg class="w-5 h-5 text-slate-400 group-hover:text-emerald-600" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 2v-6m1 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <div class="text-left">
                            <p class="font-bold">Tambah via Excel</p>
                            <p class="text-[10px] text-slate-400">Import data dalam jumlah besar</p>
                        </div>
                    </button>
                </div>
            </div>
        </div> --}}
        <div x-data="{ openDropdown: false }" class="relative flex flex-col md:flex-row gap-2 w-full md:w-auto">

            <!-- Tombol Data Terhapus (Secondary) -->
            <a href="{{ route('deleted.member') }}" wire:navigate
                class="flex items-center justify-center gap-2 px-4 py-2.5
               bg-orange-100 text-orange-700 hover:bg-orange-200
               rounded-xl font-semibold shadow-sm transition-all
               active:scale-95 w-full md:w-auto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22" />
                </svg>
                Data Terhapus
            </a>

            <!-- Tombol Tambah Data (Primary) -->
            <button @click="openDropdown = !openDropdown" @click.away="openDropdown = false"
                class="flex items-center justify-center gap-2 px-5 py-2.5
               bg-rose-600 hover:bg-rose-700 text-white
               rounded-xl font-bold shadow-lg shadow-rose-600/20
               transition-all active:scale-95 w-full md:w-auto">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>

                <span>Tambah Data</span>

                <svg class="w-4 h-4 transition-transform duration-200" :class="openDropdown ? 'rotate-180' : ''"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Dropdown -->
            <div x-show="openDropdown" x-cloak x-transition
                class="absolute right-0 top-full mt-2 w-64
               bg-white border border-slate-100
               rounded-2xl shadow-xl z-50 overflow-hidden">

                <div class="p-2 space-y-1">

                    <!-- Tambah Member -->
                    <button @click="openModal = true; editMode = false; openDropdown = false"
                        class="flex items-start gap-3 w-full px-4 py-3
                       text-sm text-slate-700 hover:bg-rose-50 hover:text-rose-600
                       rounded-xl transition-colors group">

                        <svg class="w-5 h-5 mt-0.5 text-slate-400 group-hover:text-rose-600" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>

                        <div class="text-left">
                            <p class="font-bold leading-tight">Tambah Member</p>
                            <p class="text-xs text-slate-400">Input satu per satu</p>
                        </div>
                    </button>

                    <!-- Divider -->
                    <div class="border-t border-slate-100 my-1"></div>

                    <!-- Tambah Excel -->
                    <button @click="openExcelModal = true; openDropdown = false"
                        class="flex items-start gap-3 w-full px-4 py-3
                       text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-600
                       rounded-xl transition-colors group">

                        <svg class="w-5 h-5 mt-0.5 text-slate-400 group-hover:text-emerald-600" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 2v-6m1 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>

                        <div class="text-left">
                            <p class="font-bold leading-tight">Tambah via Excel</p>
                            <p class="text-xs text-slate-400">Import banyak data</p>
                        </div>
                    </button>

                </div>
            </div>
        </div>

    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-widest">
                        <th class="px-6 py-4 font-bold">ID Member</th>
                        <th class="px-6 py-4 font-bold">Nama Lengkap</th>
                        <th class="px-6 py-4 font-bold">Email</th>
                        <th class="px-6 py-4 font-bold">Telepon</th>
                        <th class="px-6 py-4 font-bold">Kategori</th>
                        <th class="px-6 py-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($members as $member)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-6 py-4 truncate font-mono font-medium text-pink-600">
                                {{ substr($member->id_voucher, 0, 4) }}-{{ substr($member->id_voucher, 4) }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=random"
                                        class="w-8 h-8 rounded-full">
                                    <span class="font-bold text-slate-800 capitalize">{{ $member->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p>{{ $member->email }}</p>
                            </td>
                            </td>
                            <td class="px-6 py-4">
                                <a href="https://wa.e/+{{ $member->contact }}"
                                    class="hover:text-amber-500">+{{ $member->contact }}</a>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $member->categories === 'Gold' ? 'bg-amber-100 text-amber-600' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $member->categories }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ Auth::user()->role == 'cashier' ? route('cashier.edit', $member->id) : route('member.edit', $member->id) }}"
                                        wire:navigate title="Edit"
                                        class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <button @click="deleteId = {{ $member->id }}; showDeleteModal = true"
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
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400 italic">Data member tidak
                                ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4 px-6 pb-6">
                {{ $members->links() }}
            </div>
        </div>
    </div>

    {{-- delete --}}
    {{-- 3. MODAL POPUP DELETE (Letakkan di paling bawah file blade) --}}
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
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90"
                class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl p-6 text-center overflow-hidden">

                {{-- Hiasan Background Merah Pudar --}}
                <div
                    class="absolute top-0 left-1/2 -translate-x-1/2 -mt-10 w-32 h-32 bg-rose-50 rounded-full blur-3xl opacity-60 pointer-events-none">
                </div>

                {{-- Ikon Warning Berdenyut --}}
                <div class="relative mx-auto w-20 h-20 bg-rose-50 rounded-full flex items-center justify-center mb-5">
                    <div
                        class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center animate-pulse">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                </div>

                {{-- Teks Konfirmasi --}}
                <h3 class="text-xl font-black text-slate-800 mb-2">Hapus Member Ini?</h3>
                <p class="text-sm text-slate-500 leading-relaxed mb-8">
                    Data yang dihapus <span class="text-rose-600 font-bold">tidak dapat dikembalikan</span>. Semua
                    riwayat transaksi user ini juga akan terhapus.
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

    {{-- modal add excel --}}
    <template x-teleport="body">
        <div x-show="openExcelModal" @close-excel-modal.window="openExcelModal = false" x-cloak
            class="fixed inset-0 z-[999] flex items-center justify-center p-4">

            <div x-show="openExcelModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" @click="openExcelModal = false"
                class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

            <div x-show="openExcelModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden">

                <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-emerald-50/50">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Import Data via Excel</h3>
                            <p class="text-xs text-slate-500 font-medium">Unggah dokumen untuk pendaftaran massal</p>
                        </div>
                    </div>
                    <button @click="openExcelModal = false"
                        class="text-slate-400 hover:text-slate-600 text-2xl">&times;</button>
                </div>

                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Panduan Import</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3">
                                <span
                                    class="flex-shrink-0 w-5 h-5 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-[10px] font-bold">1</span>
                                <p class="text-xs text-slate-600 leading-relaxed">Gunakan template resmi untuk
                                    menghindari error sistem.</p>
                            </li>
                            <li class="flex gap-3">
                                <span
                                    class="flex-shrink-0 w-5 h-5 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-[10px] font-bold">2</span>
                                <p class="text-xs text-slate-600 leading-relaxed">Pastikan kolom <b
                                        class="text-slate-800">Email</b> dan <b class="text-slate-800">No WA</b> unik.
                                </p>
                            </li>
                            <li class="flex gap-3">
                                <span
                                    class="flex-shrink-0 w-5 h-5 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-[10px] font-bold">3</span>
                                <p class="text-xs text-slate-600 leading-relaxed">Format file harus <b
                                        class="text-emerald-600">.xlsx</b> atau <b class="text-emerald-600">.csv</b>.
                                </p>
                            </li>
                        </ul>

                        <a href="#"
                            class="inline-flex items-center gap-2 text-xs font-bold text-emerald-600 bg-emerald-50 px-4 py-2 rounded-lg hover:bg-emerald-100 transition-colors mt-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Download Template Excel
                        </a>
                    </div>

                    <div class="space-y-4">
                        <label
                            class="group relative flex flex-col items-center justify-center w-full h-48 border-2 border-dashed border-slate-200 rounded-3xl cursor-pointer hover:bg-emerald-50/50 hover:border-emerald-300 transition-all">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <div
                                    class="w-12 h-12 bg-slate-50 text-slate-400 group-hover:bg-emerald-100 group-hover:text-emerald-600 rounded-full flex items-center justify-center mb-3 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                </div>
                                <p class="text-sm font-bold text-slate-700">Pilih File</p>
                                <p class="text-[10px] text-slate-400 mt-1">atau tarik file ke sini</p>
                            </div>
                            <input type="file" class="hidden" wire:model="file_excel"
                                accept=".xlsx, .xls, .csv" />
                        </label>

                        <div wire:loading wire:target="file_excel"
                            class="text-[10px] text-emerald-600 font-bold animate-pulse text-center">
                            Mengunggah file ke server...
                        </div>

                        <button type="button" wire:click="importExcel" wire:loading.attr="disabled"
                            class="w-full py-3 bg-emerald-600 text-white rounded-xl font-bold shadow-lg shadow-emerald-600/20 hover:bg-emerald-700 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                            <span wire:loading.remove wire:target="importExcel">Mulai Import Data</span>
                            <span wire:loading wire:target="importExcel text-white animate-spin">
                                <svg class="inline w-4 h-4 mr-2" viewBox="0 0 24 24">...</svg> Memproses...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>


    {{-- modal add data --}}
    <template x-teleport="body">
        <div x-show="openModal" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4">
            <div x-show="openModal" x-transition.opacity @click="openModal = false"
                class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

            <div x-show="openModal" x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 translate-y-4"
                class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-slate-800"
                        x-text="editMode ? 'Edit Member' : 'Tambah Member Baru'"></h3>
                    <button @click="openModal = false"
                        class="text-slate-400 hover:text-slate-600 font-bold text-2xl">&times;</button>
                </div>

                <form wire:submit="save" class="p-6 space-y-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Lengkap</label>
                            <input type="text" wire:model="name"
                                class="w-full bg-slate-50 border-1 border-slate-500 border-slate-200 rounded-xl p-2 text-sm focus:ring-pink-500 @error('name') border-red-500 @enderror">
                            @error('name')
                                <span class="text-rose-500 text-[10px]">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Email</label>
                            <input type="email" wire:model="email"
                                class="w-full bg-slate-50 border-1 border-slate-500 p-2 border-slate-200 rounded-xl py-2 text-sm focus:ring-pink-500 @error('email') border-red-500 @enderror">
                            @error('email')
                                <span class="text-rose-500 text-[10px]">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">
                                No WhatsApp
                            </label>

                            <div class="relative flex items-center">
                                <span class="absolute left-3 text-sm text-slate-800 font-semibold pointer-events-none">
                                    +62
                                </span>

                                <input type="text" wire:model="no_wa"
                                    class="w-full pl-12 bg-slate-50 border border-slate-300 rounded-xl p-2 text-sm focus:ring-pink-500
                            @error('no_wa') border-red-500 @enderror"
                                    placeholder="8123456789" />
                            </div>

                            @error('no_wa')
                                <span class="text-rose-500 text-[10px]">{{ $message }}</span>
                            @enderror
                        </div>


                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kategori</label>
                            <select wire:model="role"
                                class="w-full bg-slate-50 border-slate-200 rounded-xl p-2 border-1 text-sm focus:ring-pink-500 @error('role') border-red-500 @enderror">
                                <option value="">Pilih Kategori</option>
                                @foreach ($dataCategories as $item)
                                    <option value="{{ $item->name_categories }}" class="capitalize">{{ $item->name_categories }}</option>
                                @endforeach
                                <option value="lainnya">Lainnya</option>
                            </select>
                            @error('role')
                                <span class="text-rose-500 text-[10px]">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Id-Member</label>
                            <input type="text" readonly wire:model="id_unik"
                                class="w-full bg-slate-50 border-slate-200 rounded-xl p-2 text-sm focus:ring-pink-500 @error('id_unik') border-red-500 @enderror">
                            @error('id_unik')
                                <span class="text-rose-500 text-[10px]">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Scan Kartu</label>
                            <input type="text" wire:model="id_card"
                                class="w-full bg-slate-50 border-1 border-slate-500 border-slate-200 rounded-xl p-2 text-sm focus:ring-pink-500 @error('id_card') border-red-500 @enderror">
                            @error('id_card')
                                <span class="text-rose-500 text-[10px]">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-8 flex gap-3">
                        <button type="submit"
                            class="flex-1 py-3 bg-rose-600 text-white rounded-xl font-bold hover:bg-rose-700 transition-all shadow-lg shadow-pink-600/20">
                            <span wire:loading.remove wire:target="save">Simpan Data</span>
                            <span wire:loading wire:target="save">Proses...</span>
                        </button>
                        <button @click="openModal = false" type="button"
                            class="flex-1 py-3 bg-slate-100 text-slate-600 rounded-xl font-bold hover:bg-slate-200 transition-all">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
