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

        {{-- TAMPILAN MEMBER TERPILIH --}}
        @if ($category === 'tertentu' && count($selectedMembers) > 0)
            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 mt-4 animate-fade-in-down">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="font-bold text-slate-700">
                        Daftar Penerima <span class="text-rose-600">({{ count($selectedMembers) }})</span>
                    </h4>
                    <button type="button" @click="showMemberModal = true"
                        class="text-xs font-bold text-rose-600 hover:text-rose-800 hover:underline">
                        + Tambah / Edit Member
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach ($selectedUsersList as $user)
                        <div wire:key="selected-user-{{ $user->id }}"
                            class="flex items-center justify-between p-3 bg-white border border-slate-200 rounded-xl shadow-sm">
                            <div class="flex items-center gap-3 overflow-hidden">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random&size=32"
                                    class="w-8 h-8 rounded-full shrink-0">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-800 truncate">{{ $user->name }}</p>
                                    <p class="text-[10px] text-slate-400 truncate">ID: {{ $user->id }}</p>
                                </div>
                            </div>
                            <button type="button" wire:click="removeMember({{ $user->id }})"
                                class="text-slate-400 hover:text-rose-500 hover:bg-rose-50 p-1.5 rounded-lg transition-colors"
                                title="Hapus user ini">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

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
                        {{-- 1. Tambahkan wire:key UNIK di elemen pembungkus (label/div) --}}
                        <label wire:key="member-{{ $item->id }}"
                            class="flex items-center justify-between p-4 border border-slate-100 rounded-2xl cursor-pointer hover:bg-slate-50 transition-all group {{ in_array($item->id, $selectedMembers) ? 'bg-rose-50 border-rose-200' : '' }}">

                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($item->name) }}&background=random"
                                    class="w-10 h-10 rounded-full shadow-sm">
                                <div>
                                    <p class="text-sm font-bold text-slate-800 capitalize">{{ $item->name }}</p>
                                    <p class="text-xs text-slate-500 italic">ID: {{ $item->id }} •
                                        {{ ucfirst($item->role) }}</p>
                                </div>
                            </div>

                            {{-- 2. Tambahkan modifier .live agar update realtime --}}
                            <input type="checkbox" value="{{ $item->id }}" wire:model.live="selectedMembers"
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
