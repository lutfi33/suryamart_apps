<div class="max-w-4xl mx-auto space-y-6" x-data="{ category: 'semua', showMemberModal: false }">
    <x-slot name="title">Tambah Voucher Baru</x-slot>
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
    {{-- Notifikasi Error --}}
    @if (session()->has('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="mb-4 flex items-center gap-3 p-4 bg-rose-50 border border-rose-100 rounded-2xl shadow-sm">

            <div class="flex-shrink-0 w-8 h-8 bg-rose-500 text-white rounded-full flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div class="flex-1">
                <p class="text-sm font-bold text-rose-900">Gagal!</p>
                <p class="text-xs text-rose-700 font-medium">{{ session('error') }}</p>
            </div>

            <button @click="show = false" class="text-rose-400 hover:text-rose-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif
    <form wire:submit.prevent="store" class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Voucher</label>
                <input type="text"
                    class="w-full bg-slate-50 border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-pink-500"
                    placeholder="Contoh: Voucher Makan Siang Gratis">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nominal (Rp)</label>
                <input type="number"
                    class="w-full bg-slate-50 border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-pink-500"
                    placeholder="0">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Bulan & Tahun Tenggat</label>
                <input type="month"
                    class="w-full bg-slate-50 border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-pink-500">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-slate-700 mb-2">Kategori Voucher</label>
                <select wire:model.live="category" x-model="category"
                    @change="if(category === 'tertentu') showMemberModal = true"
                    class="w-full bg-slate-50 border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-pink-500">
                    <option value="semua">Semua</option>
                    <option value="dosen">Dosen</option>
                    <option value="tendik">Tendik</option>
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="tertentu">Pilihan Tertentu...</option>
                </select>
            </div>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit"
                class="flex-1 cursor-pointer bg-pink-600 text-white py-3 rounded-xl font-bold shadow-lg shadow-pink-600/20 hover:bg-pink-700 transition-all">Buat
                Voucher
                <span wire:loading.remove>Buat Voucher</span>
                <span wire:loading>Memproses...</span>
            </button>
        </div>
    </form>

    <template x-teleport="body">
        <div x-show="showMemberModal" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4">
            <div x-show="showMemberModal" x-transition.opacity class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"
                @click="showMemberModal = false"></div>

            <div x-show="showMemberModal" x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl flex flex-col max-h-[85vh]">

                <div class="p-6 border-b border-slate-100">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-slate-800">Pilih Member Spesifik</h3>
                        <span class="bg-pink-100 text-pink-600 text-xs font-bold px-3 py-1 rounded-full">
                            {{ count($selectedMembers) }} Terpilih
                        </span>
                    </div>
                    <input type="text" wire:model.live="searchMember"
                        class="w-full bg-slate-100 border-none rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-pink-500"
                        placeholder="Cari nama atau ID member...">
                </div>

                <div class="overflow-y-auto p-6 space-y-3">
                    @forelse ($dataMember as $item)
                        <label
                            class="flex items-center justify-between p-4 border border-slate-100 rounded-2xl cursor-pointer hover:bg-slate-50 transition-all group">
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($item->name) }}&background=random"
                                    class="w-10 h-10 rounded-full shadow-sm">
                                <div>
                                    <p class="text-sm font-bold text-slate-800 capitalize">{{ $item->name }}</p>
                                    <p class="text-xs text-slate-500 italic">ID: {{ $item->id_voucher ?? $item->id }} •
                                        {{ ucfirst($item->role) }}</p>
                                </div>
                            </div>
                            <input type="checkbox" value="{{ $item->id }}" wire:model="selectedMembers"
                                class="w-6 h-6 text-pink-600 border-slate-300 rounded-lg focus:ring-pink-500 cursor-pointer">
                        </label>
                    @empty
                        <div class="text-center py-10 text-slate-400 italic text-sm">Member tidak ditemukan.</div>
                    @endforelse
                </div>

                <div class="p-6 border-t border-slate-100 bg-slate-50/50 rounded-b-3xl">
                    <button @click="showMemberModal = false"
                        class="w-full bg-slate-900 text-white py-3.5 rounded-xl font-bold hover:bg-slate-800 transition-all shadow-lg">
                        Selesai Memilih ({{ count($selectedMembers) }} Member)
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
