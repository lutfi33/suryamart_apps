<div class="max-w-4xl mx-auto space-y-6" x-data="{ category: 'semua', showMemberModal: false }">
    <x-slot name="title">Tambah Voucher Baru</x-slot>

    <form wire:submit.prevent="store" class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100 space-y-6">
        {{-- Tampilkan Pesan Sukses/Error --}}
        @if (session()->has('message'))
            <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg">
                {{ session('message') }}
            </div>
        @endif
        @if (session()->has('error'))
            <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg">
                {{ session('error') }}
            </div>
        @endif
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Voucher</label>
                <input wire:model="name_voucher" type="text"
                    class="w-full bg-slate-100 border-slate-400 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500"
                    placeholder="Contoh: Voucher Spesial Tahun Baru">
                @error('name_voucher')
                    <span class="text-xs text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nominal (Rp)</label>

                {{-- Tambahkan wire:loading.attr="disabled" agar user tidak bisa ketik saat sedang loading --}}
                <input type="number" wire:model="nominal" wire:loading.attr="disabled"
                    class="w-full bg-slate-100 border-slate-400 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 disabled:bg-slate-200"
                    placeholder="0">

                {{-- Indikator Loading Kecil (Opsional) --}}
                <span wire:loading wire:target="category" class="text-xs text-rose-500 mt-1">
                    Mengambil data nominal...
                </span>

                @error('nominal')
                    <span class="text-xs text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Kategori Voucher</label>

                {{-- wire:model.live WAJIB ADA agar hook 'updatedCategory' jalan --}}
                <select wire:model.live="category" x-model="category"
                    @change="if(category === 'tertentu') showMemberModal = true"
                    class="w-full bg-slate-100 border-slate-400 rounded-xl py-3 px-4 focus:ring-2 focus:ring-pink-500">

                    <option value="semua">Semua</option>

                    @foreach ($dataCategories as $item)
                        {{-- Pastikan value sesuai dengan yang dicari di database --}}
                        <option value="{{ $item->name_categories }}" class="capitalize">
                            {{ $item->name_categories }}
                        </option>
                    @endforeach

                    <option value="tertentu">Pilihan Tertentu...</option>
                </select>
            </div>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit"
                class="flex-1 cursor-pointer bg-rose-600 text-white py-3 rounded-xl font-bold shadow-lg shadow-pink-600/20 hover:bg-rose-700 transition-all">Buat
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
                        <span class="bg-pink-100 text-rose-600 text-xs font-bold px-3 py-1 rounded-full">
                            {{ count($selectedMembers) }} Terpilih
                        </span>
                    </div>
                    <input type="text" wire:model.live="searchMember"
                        class="w-full bg-slate-100 border-none rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-rose-500"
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
                                class="w-6 h-6 text-rose-600 border-slate-300 rounded-lg focus:ring-rose-500 cursor-pointer">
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
