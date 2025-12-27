<div x-data="{ activeTab: 'scan' }" class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Input Voucher Member</h2>
            <p class="text-sm text-slate-500 mt-1">Pilih metode identifikasi member untuk memberikan voucher.</p>
        </div>
        
        <div class="flex bg-slate-200/50 p-1 rounded-xl w-fit">
            <button @click="activeTab = 'scan'" 
                :class="activeTab === 'scan' ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-bold transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
                Scan Kartu
            </button>
            <button @click="activeTab = 'search'" 
                :class="activeTab === 'search' ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-bold transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Cari Nama
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100 min-h-[400px]">
                
                <div x-show="activeTab === 'scan'" x-transition:enter.duration.300ms>
                    <div class="max-w-md mx-auto text-center space-y-6 py-10">
                        <div class="w-32 h-32 bg-pink-50 text-pink-600 rounded-full flex items-center justify-center mx-auto ring-8 ring-pink-50/50">
                            <svg class="w-16 h-16 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-800">Siap Melakukan Scan</h3>
                            <p class="text-slate-500 mt-2">Tempelkan kartu member pada scanner atau masukkan ID kartu secara manual di bawah ini.</p>
                        </div>
                        <div class="relative">
                            <input type="text" autofocus 
                                class="w-full bg-slate-100 border-none rounded-2xl py-4 px-6 text-center text-2xl font-mono tracking-[0.5em] focus:ring-2 focus:ring-pink-500 transition-all"
                                placeholder="---- ---- ----">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400">
                                <kbd class="px-2 py-1 bg-white rounded border border-slate-200 shadow-sm text-xs font-bold">ENTER</kbd>
                            </span>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'search'" x-transition:enter.duration.300ms x-cloak>
                    <div class="space-y-6">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </span>
                            <input type="text" 
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl py-4 pl-12 pr-6 text-lg focus:ring-2 focus:ring-pink-500 focus:bg-white transition-all"
                                placeholder="Ketik nama member atau nomor HP...">
                        </div>

                        <div class="divide-y divide-slate-100">
                            <div class="py-4 flex items-center justify-between group hover:bg-slate-50 px-4 rounded-xl transition-all">
                                <div class="flex items-center gap-4">
                                    <img src="https://ui-avatars.com/api/?name=Andi+Herlambang&background=random" class="w-12 h-12 rounded-full shadow-sm">
                                    <div>
                                        <p class="font-bold text-slate-800">Andi Herlambang</p>
                                        <p class="text-xs text-slate-500">ID: 100293 • 0812-3456-7890</p>
                                    </div>
                                </div>
                                <button class="px-4 py-2 bg-pink-100 text-pink-600 rounded-xl text-xs font-bold hover:bg-pink-600 hover:text-white transition-all">
                                    Pilih Member
                                </button>
                            </div>
                            <div class="py-4 flex items-center justify-between group hover:bg-slate-50 px-4 rounded-xl transition-all">
                                <div class="flex items-center gap-4">
                                    <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=random" class="w-12 h-12 rounded-full shadow-sm">
                                    <div>
                                        <p class="font-bold text-slate-800">Budi Santoso</p>
                                        <p class="text-xs text-slate-500">ID: 100554 • 0857-1122-3344</p>
                                    </div>
                                </div>
                                <button class="px-4 py-2 bg-pink-100 text-pink-600 rounded-xl text-xs font-bold hover:bg-pink-600 hover:text-white transition-all">
                                    Pilih Member
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl p-6 text-white shadow-lg relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
                <h4 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Ringkasan Kuota</h4>
                <div class="space-y-4">
                    <div class="flex justify-between items-end">
                        <div>
                            <p class="text-xs text-slate-400">Total Voucher Keluar</p>
                            <p class="text-2xl font-bold">1,240 <span class="text-xs font-normal text-slate-500">pcs</span></p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-emerald-400 font-bold">+12%</p>
                            <p class="text-[10px] text-slate-500 uppercase">Minggu Ini</p>
                        </div>
                    </div>
                    <div class="h-2 bg-slate-700 rounded-full overflow-hidden">
                        <div class="h-full bg-pink-600 w-3/4 rounded-full"></div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                <h4 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-pink-600 rounded-full"></span>
                    Voucher Aktif
                </h4>
                <div class="space-y-3">
                    <div class="p-3 border-2 border-dashed border-slate-100 rounded-2xl group hover:border-pink-200 transition-all cursor-pointer">
                        <p class="text-xs font-bold text-pink-600 uppercase">DISKON BELANJA</p>
                        <p class="text-sm font-bold text-slate-800">Potongan Rp 50.000</p>
                        <p class="text-[10px] text-slate-400 mt-1 italic">Min. Belanja Rp 500.000</p>
                    </div>
                    <div class="p-3 border-2 border-dashed border-slate-100 rounded-2xl group hover:border-pink-200 transition-all cursor-pointer">
                        <p class="text-xs font-bold text-blue-600 uppercase">GRATIS ONGKIR</p>
                        <p class="text-sm font-bold text-slate-800">Khusus Member Gold</p>
                        <p class="text-[10px] text-slate-400 mt-1 italic">Tanpa Minimum Belanja</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>