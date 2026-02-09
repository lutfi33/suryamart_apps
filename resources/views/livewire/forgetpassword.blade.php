<div class="min-h-screen flex items-center justify-center bg-slate-100" x-data="{ showModal: @entangle('showModal') }">

    <div class="w-full max-w-md p-8 bg-white rounded-2xl shadow-xl border border-slate-100">
        {{-- Header --}}
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-rose-50 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h6 class="text-xl font-bold text-slate-800">Lupa Password?</h6>
            <p class="text-sm text-slate-500 mt-2">Masukkan nomor WhatsApp yang terdaftar untuk mereset password Anda.
            </p>
        </div>

        {{-- Form --}}
        <form wire:submit.prevent="checkNumber">
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    No. WhatsApp
                </label>

                <div class="relative">
                    <!-- Prefix bendera -->
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg viewBox="0 0 3 2" class="w-6 h-4 rounded-sm shadow" xmlns="http://www.w3.org/2000/svg">
                            <rect width="3" height="1" y="0" fill="#CE1126" />
                            <rect width="3" height="1" y="1" fill="#FFFFFF" />
                        </svg>
                    </span>

                    <input type="tel" wire:model.defer="telp"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-14 pr-4
                       focus:ring-2 focus:ring-rose-500 outline-none transition-all
                       font-bold text-slate-700
                       @error('telp') border-rose-500 bg-rose-50 @enderror"
                        placeholder="812xxxxxxx">
                </div>

                @error('telp')
                    <span class="text-rose-500 text-xs font-bold mt-2 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <button type="submit" wire:loading.attr="disabled"
                class="w-full cursor-pointer bg-rose-600 text-white py-3.5 rounded-xl font-bold
               shadow-lg shadow-rose-600/20 hover:bg-rose-700 hover:shadow-xl
               transition-all active:scale-95 flex justify-center items-center gap-2">

                <span wire:loading.remove wire:target="checkNumber">
                    Cari Akun
                </span>

                <div wire:loading wire:target="checkNumber" class="flex items-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                    </svg>
                    <span>Mencari...</span>
                </div>
            </button>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" wire:navigate
                    class="text-sm font-bold text-slate-400 hover:text-rose-600 transition-colors">
                    &larr; Kembali ke Login
                </a>
            </div>
        </form>

    </div>

    {{-- MODAL POPUP (Muncul jika nomor ditemukan) --}}
    <template x-teleport="body">
        <div x-show="showModal" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4">

            {{-- Backdrop --}}
            <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" @click="showModal = false"
                class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

            {{-- Modal Content --}}
            <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl p-6 text-center overflow-hidden">

                {{-- Icon Sukses --}}
                <div class="mx-auto w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mb-5">
                    <svg class="w-10 h-10 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

                <h3 class="text-xl font-black text-slate-800 mb-2">Akun Ditemukan!</h3>

                @if ($userData)
                    <div class="bg-slate-50 rounded-xl p-3 mb-6 border border-slate-100">
                        <p class="text-xs text-slate-400 uppercase font-bold tracking-wider">Nama Pengguna</p>
                        <p class="text-lg font-bold text-slate-800">{{ $userData->name }}</p>
                        <p class="text-lg font-bold text-slate-800">{{ $userData->contact }}</p>
                    </div>
                @endif

                <p class="text-sm text-slate-500 leading-relaxed mb-6">
                    Kami akan mengirimkan instruksi reset password ke WhatsApp Anda.
                </p>

                {{-- Tombol Aksi --}}
                <div class="space-y-3">
                    {{-- 
                        Ganti '628xxx' di bawah dengan Nomor WA Admin/Bot Anda 
                        Isi pesan otomatis disesuaikan.
                    --}}
                    <button wire:click="verif" wire:loading.attr="disabled"
                        class="flex items-center justify-center gap-2 w-full py-3.5 px-4 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl font-bold shadow-lg shadow-emerald-500/30 transition-all active:scale-95 disabled:opacity-70 disabled:cursor-not-allowed">

                        {{-- TAMPILAN NORMAL (Hilang saat verif berjalan) --}}
                        {{-- Perbaikan: wire:target="verif" --}}
                        <span wire:loading.remove wire:target="verif" class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                            </svg>
                            Kirim Kode via WhatsApp
                        </span>

                        {{-- TAMPILAN LOADING (Muncul saat verif berjalan) --}}
                        {{-- Perbaikan: wire:target="verif" --}}
                        <span wire:loading wire:target="verif" class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Memproses...
                        </span>

                    </button>


                    <button @click="showModal = false"
                        class="w-full py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold transition-colors">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
