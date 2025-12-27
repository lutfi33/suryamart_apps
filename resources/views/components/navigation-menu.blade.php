<header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 md:px-8 shrink-0 z-30">
    <div class="flex items-center gap-4">
        <button type="button" @click.stop="mobileMenuOpen = true"
            class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>


    </div>

    <div class="flex items-center gap-3">
        <button class="p-2 text-slate-400 hover:text-pink-600 transition-colors relative cursor-pointer">
            <svg class="w-6 h-6 " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            <span class="absolute top-2 right-2 w-2 h-2 bg-pink-800 rounded-full border-2 border-white"></span>
        </button>

        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.away="open = false" class="flex items-center gap-2 focus:outline-none">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=db2777&color=fff"
                    class="w-8 h-8 rounded-full ring-2 ring-white shadow-sm cursor-pointer">
                <svg class="w-4 h-4 text-slate-400 transition-transform cursor-pointer" :class="open ? 'rotate-180' : ''"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 py-1 z-50">
                <a href="{{ route('profile') }}" wire:navigate class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Profil Saya</a>
                <a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Pengaturan</a>
                <hr class="my-1 border-slate-100">
                <div x-data="{ openLogout: false }">
                    <button type="button" @click="openLogout = true"
                        class="w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 font-medium transition-colors cursor-pointer">
                        Keluar
                    </button>

                    <template x-teleport="body">
                        <div x-show="openLogout" x-cloak
                            class="fixed inset-0 z-[999] flex items-center justify-center p-4">

                            <div x-show="openLogout" x-transition.opacity @click="openLogout = false"
                                class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"></div>

                            <div x-show="openLogout" x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                class="relative w-full max-w-sm bg-white rounded-2xl p-6 shadow-xl border border-slate-100 text-center">

                                <div
                                    class="mx-auto w-12 h-12 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mb-4">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>

                                <h3 class="text-lg font-bold text-slate-900">Konfirmasi Keluar</h3>
                                <p class="text-sm text-slate-500 mt-2">Apakah Anda yakin ingin mengakhiri sesi ini?</p>

                                <div class="mt-6 flex flex-col gap-2">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-full py-2 cursor-pointer bg-rose-700 text-white rounded-xl font-bold hover:bg-rose-500 transition-all">
                                            Ya, Keluar
                                        </button>
                                    </form>

                                    <button @click="openLogout = false"
                                        class="w-full py-2 bg-slate-100 text-slate-600 rounded-xl font-bold hover:bg-slate-200 transition-all">
                                        Batal
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</header>
