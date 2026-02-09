<div class="min-h-screen flex items-center justify-center bg-slate-100">

    <div class="w-full max-w-md p-8 bg-white rounded-2xl shadow-xl">
        @if (session()->has('success'))
            <div class="mb-4 p-3 bg-emerald-50 text-emerald-600 text-sm font-bold rounded-xl flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif
        <img src="{{ asset('img/logo-suryamart.png') }}" alt="">
        <h6 class="text-xl font-bold text-slate-800 my-4 text-center">
            Login Aplikasi
        </h6>

        <form wire:submit="login">

            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Email atau No. WhatsApp</label>
                <input type="text" wire:model="email"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 outline-none transition-all @error('email') border-rose-500 @enderror"
                    placeholder="user@mail.com atau 0812...">

                @error('email')
                    <span class="text-rose-500 text-xs font-bold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                {{-- AREA LABEL & LUPA PASSWORD --}}
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-sm font-bold text-slate-700">Password</label>

                    {{-- Tombol Lupa Password --}}
                    <a href="{{ route('forget') }}" wire:navigate tabindex="-1"
                        class="text-xs font-bold text-rose-600 hover:text-rose-800 hover:underline transition-all cursor-pointer">
                        Lupa Password?
                    </a>
                </div>

                {{-- WRAPPER INPUT DENGAN ALPINE.JS --}}
                <div x-data="{ show: false }" class="relative">

                    {{-- INPUT PASSWORD --}}
                    {{-- Perhatikan penambahan :type, pr-10, dan penghapusan type="password" manual --}}
                    <input :type="show ? 'text' : 'password'" wire:model="password"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-4 pr-12 focus:ring-2 focus:ring-rose-500 outline-none transition-all"
                        placeholder="Masukkan password Anda">

                    {{-- TOMBOL MATA (EYE ICON) --}}
                    <button type="button" @click="show = !show"
                        class="absolute right-0 top-0 h-full px-4 flex items-center justify-center text-slate-400 hover:text-rose-600 transition-colors cursor-pointer"
                        tabindex="-1">

                        {{-- Ikon Mata Terbuka (Muncul saat show = false / password tersembunyi) --}}
                        <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>

                        {{-- Ikon Mata Tercoret (Muncul saat show = true / password terlihat) --}}
                        <svg x-show="show" style="display: none;" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>

                </div>

                @error('password')
                    <span class="text-rose-500 text-xs font-bold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" wire:loading.attr="disabled"
                class="w-full cursor-pointer bg-rose-600 text-white py-3 rounded-xl font-bold shadow-lg shadow-rose-600/20 hover:bg-rose-700 transition-all active:scale-95 flex justify-center items-center relative">

                {{-- Teks Normal --}}
                <span wire:loading.remove wire:target="login">Masuk</span>

                {{-- State Loading (Ikon & Teks Sejajar) --}}
                <div wire:loading wire:target="login" class="flex items-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <span>Memproses...</span>
                </div>
            </button>
        </form>
    </div>

</div>
