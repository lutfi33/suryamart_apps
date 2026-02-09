<div class="max-w-7xl mx-auto space-y-8">

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('member') }}" wire:navigate
                class="p-2 bg-white border border-slate-200 rounded-xl text-slate-500 hover:text-rose-600 hover:border-rose-200 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Detail Member</h1>
                <p class="text-sm text-slate-500">Update data diri dan pantau riwayat saldo.</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800">Informasi Pribadi</h3>
                    <span
                        class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $role === 'dosen' ? 'bg-indigo-100 text-indigo-600' : 'bg-emerald-100 text-emerald-600' }}">
                        {{ $role }}
                    </span>
                </div>

                <form wire:submit="update" class="p-8 space-y-6">
                    @if (session()->has('success'))
                        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                            class="p-4 bg-emerald-50 text-emerald-700 text-sm font-bold rounded-xl flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">
                                ID Card (RFID)
                            </label>

                            <div class="grid grid-cols-2 gap-3">
                                <!-- Prefix (6 digit pertama) -->
                                <div class="relative">
                                    <input type="number" wire:model.defer="id_card_prefix" readonly
                                        class="w-full bg-slate-100 border border-slate-200 rounded-xl py-3 px-4 
                       font-mono text-slate-500 cursor-not-allowed text-center"
                                        maxlength="6">
                                </div>

                                <!-- Suffix (bisa diedit) -->
                                <div class="relative">
                                    <input type="number" wire:model.defer="id_card_suffix" placeholder="Sisa digit"
                                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4
                       focus:ring-2 focus:ring-rose-500 font-mono text-slate-600">

                                </div>
                            </div>
                        </div>


                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Lengkap</label>
                            <input type="text" wire:model="name"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500">
                            @error('name')
                                <span class="text-rose-500 text-[10px]">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Email</label>
                            <input type="email" wire:model="email"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500">
                            @error('email')
                                <span class="text-rose-500 text-[10px]">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">No WhatsApp</label>
                            <input type="text" wire:model="no_wa"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500">
                            @error('no_wa')
                                <span class="text-rose-500 text-[10px]">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Kategori</label>
                            <select wire:model="categories"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500">
                                <option value="{{ $categories }}">{{ $categories }}</option>
                                @foreach ($dataCategories as $item)
                                    <option value="{{ $item->name_categories }}" class="capitalize">
                                        {{ $item->name_categories }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-50 flex justify-end">
                        <button type="submit"
                            class="bg-rose-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-rose-700 shadow-lg shadow-rose-600/20 transition-all active:scale-95 flex items-center gap-2">
                            <span wire:loading.remove>Simpan Perubahan</span>
                            <span wire:loading class="flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                Menyimpan...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-6">
            <div
                class="bg-gradient-to-br from-orange-500 to-rose-700 rounded-3xl p-6 text-white shadow-xl shadow-rose-600/30 relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
                <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-32 h-32 bg-purple-500/20 rounded-full blur-2xl">
                </div>

                <div class="relative z-10">
                    <p class="text-rose-100 text-xs font-bold uppercase tracking-widest mb-1">Total Saldo Aktif</p>
                    <h2 class="text-3xl font-black mb-6">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</h2>

                    <div class="flex items-center justify-between border-t border-white/20 pt-4">
                        <div>
                            <p class="text-[10px] text-rose-100 uppercase">Jumlah Voucher</p>
                            <p class="font-bold">{{ $totalVoucher }} Kupon</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] text-rose-100 uppercase">Status</p>
                            <p class="font-bold flex items-center gap-1">
                                <span class="w-2 h-2 bg-emerald-400 rounded-full"></span> Active
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
                <h4 class="font-bold text-slate-800 mb-4">Aksi Cepat</h4>
                <div class="space-y-3">

                    <button type="button" wire:click="resetPassword"
                        wire:confirm="Apakah Anda yakin ingin mereset password user ini? Password akan diubah menjadi sama dengan nomor Telepon mereka."
                        wire:loading.attr="disabled" wire:loading.class="opacity-50 cursor-not-allowed"
                        class="w-full flex items-center justify-between p-3 bg-slate-50 hover:bg-rose-50 rounded-xl group transition-colors">

                        <div class="flex items-center cursor-pointer gap-3">
                            <div
                                class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-slate-400 group-hover:text-rose-600 shadow-sm transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                </svg>
                            </div>
                            <div class="text-left">
                                <span class="text-sm font-bold text-slate-600 group-hover:text-rose-700 block">Reset
                                    Password</span>

                                <span wire:loading wire:target="resetPassword"
                                    class="text-[10px] text-rose-500 font-medium">
                                    Sedang mereset...
                                </span>
                            </div>
                        </div>

                        <svg wire:loading.remove wire:target="resetPassword"
                            class="w-4 h-4 text-slate-300 group-hover:text-rose-500 transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>

                        <svg wire:loading wire:target="resetPassword" class="animate-spin w-4 h-4 text-rose-600"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>

                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-50 bg-slate-50/50">
                <h3 class="font-bold text-slate-800">Riwayat Transaksi</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                            <th class="px-6 py-4 font-semibold">ID-USER</th>
                            <th class="px-6 py-4 font-semibold">Pembelian</th>
                            <th class="px-6 py-4 font-semibold">Tanggal</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($transaksi as $item)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 text-sm font-medium text-blue-600 capitalize">
                                    {{ $item->user->name }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-slate-600">Rp
                                    {{ number_format($item->total_amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-sm text-slate-500">{{ $item->dateTime }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-600">Success</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-50 bg-slate-50/50">
                <h3 class="font-bold text-slate-800">Data Voucher</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                            <th class="px-6 py-4 font-semibold">Voucher</th>
                            <th class="px-6 py-4 font-semibold">Amount</th>
                            <th class="px-6 py-4 font-semibold">Active</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($vouchers as $item)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 text-sm font-medium text-blue-600">{{ $item->name_voucher }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">Rp
                                    {{ number_format($item->pivot->saldo, 0, ',', '.') }}</td>

                                <td class="px-6 py-4 text-sm font-semibold text-slate-900">
                                    {{ \Carbon\Carbon::parse($item->tenggat_voucher)->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-600">Aktif</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                                    Belum ada voucher
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
