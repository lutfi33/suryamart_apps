<div>
    <div class="space-y-8">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-1">
                <div
                    class="relative h-56 w-full bg-gradient-to-br from-yellow-400 via-orange-600 to-pink-600 rounded-3xl p-6 text-white shadow-2xl shadow-indigo-200 overflow-hidden group">
                    <div
                        class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-all">
                    </div>
                    <div class="absolute -left-10 -bottom-10 w-32 h-32 bg-indigo-400/20 rounded-full blur-2xl"></div>

                    <div class="relative h-full flex flex-col justify-between">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-xs text-indigo-100 font-medium uppercase tracking-widest">Premium Member
                                </p>
                                <h3 class="text-lg font-bold mt-1">Voucher Belanja</h3>
                            </div>
                            <svg class="w-10 h-10 text-white/80" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z" />
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs text-indigo-100 mb-1">Total Balance</p>
                            <p class="text-3xl font-extrabold tracking-tight">Rp 45.250.000</p>
                        </div>

                        <div class="flex justify-between items-end">
                            <div class="flex gap-4">
                                <div>
                                    <p class="text-[10px] text-indigo-100 uppercase">Valid Thru</p>
                                    <p class="text-sm font-semibold">12/28</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-indigo-100 uppercase">Card Holder</p>
                                    <p class="text-sm font-semibold">{{ Auth::user()->name }}</p>
                                </div>
                            </div>
                            <div class="flex -space-x-2">
                                <div class="w-8 h-8 rounded-full bg-white/20 border border-white/30 backdrop-blur-md">
                                </div>
                                <div class="w-8 h-8 rounded-full bg-white/40 border border-white/30 backdrop-blur-md">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div
                    class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-5 hover:border-indigo-200 transition-all">
                    <div
                        class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm font-medium">Penggunaan Voucher</p>
                        <h4 class="text-2xl font-bold text-slate-800">Rp 12.400.000</h4>
                        <p class="text-emerald-500 text-xs font-bold mt-1">Total</p>
                    </div>
                </div>

                <div
                    class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-5 hover:border-rose-200 transition-all">
                    <div
                        class="w-14 h-14 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm font-medium">Voucher Tidak Digunakan</p>
                        <h4 class="text-2xl font-bold text-slate-800">Rp 5.230.000</h4>
                        <p class="text-rose-500 text-xs font-bold mt-1">Total</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                            <th class="px-6 py-4 font-semibold">ID</th>
                            <th class="px-6 py-4 font-semibold">Voucher</th>
                            <th class="px-6 py-4 font-semibold">Amount</th>
                            <th class="px-6 py-4 font-semibold">Date</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($transactions as $item)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 text-sm font-medium text-blue-600">{{ $item->id_user }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-slate-900">{{ $item->id_voucher }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">Rp
                                    {{ number_format($item->total_amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-sm text-slate-500">{{ $item->dateTime }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-600">Aktif</span>
                                    {{-- @if ($trx['status'] === 'success')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-600">Success</span>
                            @elseif($trx['status'] === 'pending')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-600">Pending</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-rose-100 text-rose-600">Failed</span>
                            @endif --}}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 bg-white p-6 rounded-3xl border border-slate-100 shadow-sm min-h-[350px]">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-bold text-slate-800 text-lg">Revenue Statistics</h3>
                    <div class="flex bg-slate-100 p-1 rounded-lg">
                        <button
                            class="px-3 py-1 text-xs font-bold bg-white text-indigo-600 rounded-md shadow-sm">Income</button>
                        <button class="px-3 py-1 text-xs font-bold text-slate-500">Outcome</button>
                    </div>
                </div>
                <div
                    class="h-64 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200 flex items-center justify-center">
                    <div class="text-center">
                        <svg class="w-12 h-12 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <p class="text-slate-400 text-sm font-medium italic">Interactive chart will be rendered here</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                <h3 class="font-bold text-slate-800 text-lg mb-6">Aktivitas Terkahir</h3>
                <div class="space-y-6">
                    @foreach ($transactions as $item)
                        <div class="flex gap-4">
                            <div
                                class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-sm font-bold text-slate-800 truncate">Transaksi Belanja</p>
                                <p class="text-xs text-slate-400">{{ $item->dateTime }}</p>
                            </div>
                            <div class="ml-auto text-sm font-bold text-rose-500 truncate">Rp {{ $item->total_amount }}</div>
                        </div>
                    @endforeach

                </div>
                <a href="{{ route('transaksi') }}" wire:navigate
                    class="block w-full text-center mt-8 py-3 bg-slate-50 hover:bg-slate-100 text-slate-600 text-sm font-bold rounded-xl transition-all">
                    View All Activity
                </a>
            </div>
        </div>
    </div>
</div>
