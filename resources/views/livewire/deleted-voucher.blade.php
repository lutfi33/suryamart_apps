<div x-data="{
    showRecoveryModal: false,
    showDeleteModal: false,
    selectedId: null
}">

    {{-- TABLE DATA --}}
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
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-[10px] uppercase tracking-[0.15em] font-black">
                        <th class="px-6 py-4">Nama Voucher</th>
                        <th class="px-6 py-4">Nominal</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Tanggal Dihapus</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($dataVoucher as $v)
                        <tr class="hover:bg-slate-50/30 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-bold text-slate-800 tracking-tight">{{ $v->name_voucher }}</span>
                                    <span class="text-[10px] font-mono text-slate-400 uppercase">ID:
                                        {{ $v->id }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-700">
                                Rp {{ number_format($v->nominal, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 bg-slate-100 text-slate-500 rounded-lg text-[10px] font-bold uppercase">
                                    {{ $v->categories }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-rose-500 font-medium text-xs">
                                {{ $v->deleted_at->format('d M Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    {{-- Tombol Recovery --}}
                                    <button @click="selectedId = {{ $v->id }}; showRecoveryModal = true"
                                        class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl transition-all"
                                        title="Pulihkan Data">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                    </button>

                                    {{-- Tombol Hapus Permanen --}}
                                    <button @click="selectedId = {{ $v->id }}; showDeleteModal = true"
                                        class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all"
                                        title="Hapus Permanen">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic">
                                Tidak ada data di tempat sampah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $dataVoucher->links() }}
        </div>
    </div>

    {{-- MODAL 1: RECOVERY (PULIHKAN) --}}
    <template x-teleport="body">
        <div x-show="showRecoveryModal" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4">

            {{-- Backdrop --}}
            <div x-show="showRecoveryModal" x-transition.opacity @click="showRecoveryModal = false"
                class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

            {{-- Konten Modal Hijau --}}
            <div x-show="showRecoveryModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90"
                class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl p-6 text-center overflow-hidden">

                {{-- Hiasan Background Hijau --}}
                <div
                    class="absolute top-0 left-1/2 -translate-x-1/2 -mt-10 w-32 h-32 bg-emerald-50 rounded-full blur-3xl opacity-60 pointer-events-none">
                </div>

                <div
                    class="relative mx-auto w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mb-5">
                    <div
                        class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                </div>

                <h3 class="text-xl font-black text-slate-800 mb-2">Pulihkan Data?</h3>
                <p class="text-sm text-slate-500 leading-relaxed mb-8">
                    Data voucher akan dikembalikan dan aktif kembali.
                </p>

                <div class="grid grid-cols-2 gap-3">
                    <button @click="showRecoveryModal = false"
                        class="py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold transition-colors">Batal</button>

                    {{-- Panggil Method restore($id) di Livewire --}}
                    <button @click="$wire.restore(selectedId); showRecoveryModal = false"
                        class="py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold shadow-lg shadow-emerald-600/20 transition-all active:scale-95">
                        Ya, Pulihkan
                    </button>
                </div>
            </div>
        </div>
    </template>

    {{-- MODAL 2: PERMANENT DELETE (HAPUS PERMANEN) --}}
    <template x-teleport="body">
        <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4">

            {{-- Backdrop --}}
            <div x-show="showDeleteModal" x-transition.opacity @click="showDeleteModal = false"
                class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

            {{-- Konten Modal Merah --}}
            <div x-show="showDeleteModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90"
                class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl p-6 text-center overflow-hidden">

                {{-- Hiasan Background Merah --}}
                <div
                    class="absolute top-0 left-1/2 -translate-x-1/2 -mt-10 w-32 h-32 bg-rose-50 rounded-full blur-3xl opacity-60 pointer-events-none">
                </div>

                <div class="relative mx-auto w-20 h-20 bg-rose-50 rounded-full flex items-center justify-center mb-5">
                    <div
                        class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center animate-pulse">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                </div>

                <h3 class="text-xl font-black text-slate-800 mb-2">Hapus Permanen?</h3>
                <p class="text-sm text-slate-500 leading-relaxed mb-8">
                    Tindakan ini <span class="font-bold text-rose-600">tidak bisa dibatalkan</span>. Data akan hilang
                    selamanya dari database.
                </p>

                <div class="grid grid-cols-2 gap-3">
                    <button @click="showDeleteModal = false"
                        class="py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold transition-colors">Batal</button>

                    {{-- Panggil Method forceDelete($id) di Livewire --}}
                    <button @click="$wire.forceDelete(selectedId); showDeleteModal = false"
                        class="py-3 px-4 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold shadow-lg shadow-rose-600/20 transition-all active:scale-95">
                        Hapus Selamanya
                    </button>
                </div>
            </div>
        </div>
    </template>

</div>
