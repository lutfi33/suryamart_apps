<div class="max-w-5xl mx-auto space-y-6" x-data="{ isEditing: false }">
    <x-slot name="title">Profil Saya</x-slot>

    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center gap-3">
            <div class="w-8 h-8 bg-emerald-500 text-white rounded-full flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </div>
            <p class="text-sm font-bold text-emerald-900">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="space-y-6">
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100 text-center">
                <div class="relative inline-block">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random&size=128" 
                         class="w-32 h-32 rounded-full ring-4 ring-slate-50 shadow-lg mx-auto mb-4">
                    <label class="absolute bottom-1 right-1 bg-rose-600 p-2 rounded-full text-white cursor-pointer hover:bg-rose-700 shadow-md">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        <input type="file" class="hidden" wire:model="photo">
                    </label>
                </div>
                
                <h2 class="text-xl font-bold text-slate-800">{{ auth()->user()->name }}</h2>
                <p class="text-xs font-bold text-rose-600 uppercase tracking-widest mt-1">{{ auth()->user()->role }}</p>
                
                <div class="mt-6 pt-6 border-t border-slate-50 flex justify-around">
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">Status</p>
                        <p class="text-sm font-bold text-emerald-600">Aktif</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">Member Sejak</p>
                        <p class="text-sm font-bold text-slate-700">{{ auth()->user()->created_at }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                <h3 class="font-bold text-slate-800 mb-4 text-sm">Informasi Kontak</h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-slate-50 text-slate-400 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        </div>
                        <span class="text-sm text-slate-600">{{ Auth::user()->email }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-slate-50 text-slate-400 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                        </div>
                        <span class="text-sm text-slate-600">+{{ Auth::user()->contact ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-50 bg-slate-50/30">
                    <h3 class="font-bold text-slate-800">Pengaturan Akun</h3>
                    <p class="text-xs text-slate-500">Perbarui informasi dasar dan kredensial akun Anda.</p>
                </div>

                <form wire:submit="updateProfile" class="p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Lengkap</label>
                            <input type="text" wire:model="name" class="w-full bg-slate-50 border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 transition-all outline-none">
                            @error('name') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Email</label>
                            <input type="email" wire:model="email" class="w-full bg-slate-50 border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 transition-all outline-none">
                            @error('email') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">No WhatsApp</label>
                            <input type="text" wire:model="no_wa" class="w-full bg-slate-50 border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 transition-all outline-none">
                             @error('no_wa') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Password Baru (Opsional)</label>
                            <input type="password" wire:model="password" class="w-full bg-slate-50 border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 transition-all outline-none" placeholder="••••••••">
                            <p class="text-[10px] text-slate-400 mt-1 italic">Kosongkan jika tidak ingin mengubah</p>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-50 flex justify-end">
                        <button type="submit" 
                                class="px-8 cursor-pointer py-3 bg-rose-600 text-white rounded-xl font-bold shadow-lg shadow-rose-600/20 hover:bg-rose-700 transition-all active:scale-95 flex items-center gap-2">
                            <span wire:loading.remove wire:target="updateProfile">Update Profil</span>
                            <span wire:loading wire:target="updateProfile" class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                            <span wire:loading wire:target="updateProfile">Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>