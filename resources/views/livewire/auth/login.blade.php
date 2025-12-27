<div class="min-h-screen flex items-center justify-center bg-slate-100">

    <div class="w-full max-w-md p-8 bg-white rounded-2xl shadow-xl">
        <img src="{{ asset('img/logo-suryamart.png') }}" alt="">
        <h6 class="text-xl font-bold text-slate-800 my-4 text-center">
            Login Aplikasi
        </h6>

        <form wire:submit="login">

            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Email atau No. WhatsApp</label>
                <input type="text" wire:model="email"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 outline-none transition-all @error('email') border-rose-500 @enderror"
                    placeholder="Contoh: user@mail.com atau 0812...">

                @error('email')
                    <span class="text-rose-500 text-xs font-bold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">Password</label>
                <input type="password" wire:model="password"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 outline-none transition-all"
                    placeholder="Masukkan password Anda">

                @error('password')
                    <span class="text-rose-500 text-xs font-bold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" wire:loading.attr="disabled"
                class="w-full cursor-pointer bg-rose-600 text-white py-3 rounded-xl font-bold shadow-lg shadow-rose-600/20 hover:bg-rose-700 transition-all active:scale-95 flex justify-center items-center">
                <span wire:loading.remove wire:target="login">Masuk</span>
                <span wire:loading wire:target="login" class="flex items-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-white flex" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    Memproses..
                </span>
            </button>
        </form>
    </div>

</div>
