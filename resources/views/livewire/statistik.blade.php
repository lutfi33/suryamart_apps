<div>
    <div class="space-y-8">

        <div class="grid grid-cols-1 lg:grid-cols-[2fr_1fr] gap-6">

            <!-- KOLOM KIRI (LEBIH BESAR) -->
            <div>
                <div
                    class="relative h-56 w-full bg-gradient-to-br from-rose-600 via-orange-600 to-yellow-400 rounded-3xl p-6 text-white shadow-2xl shadow-indigo-200 overflow-hidden group">

                    <div
                        class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-all">
                    </div>
                    <div class="absolute -left-10 -bottom-10 w-32 h-32 bg-indigo-400/20 rounded-full blur-2xl"></div>

                    <div class="relative h-full flex flex-col justify-between">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-xs text-indigo-100 font-medium uppercase tracking-widest">
                                    Voucher Belanja
                                </p>
                                <h3 class="text-lg font-bold mt-1 capitalize">{{ Auth::user()->name }}</h3>
                            </div>

                            <svg class="w-10 h-10 text-white/80" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z" />
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs text-indigo-100 mb-1">Total Balance</p>
                            <p class="text-3xl font-bold tracking-tight">
                                Rp {{ $totalSaldo->amount }}
                            </p>
                        </div>

                        <div class="flex justify-between items-end">
                            <div class="flex gap-4">
                                <div>
                                    <p class="text-[10px] text-indigo-100 uppercase">Reg-Update</p>
                                    <p class="text-sm font-semibold">{{ \Carbon\Carbon::parse($totalSaldo->updated_at)->translatedFormat('d F Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-indigo-100 uppercase">Categories</p>
                                    <p class="text-sm font-semibold">
                                        {{ Auth::user()->categories }}
                                    </p>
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

            <!-- KOLOM KANAN (LEBIH KECIL) -->
            <div class="space-y-6">
                <div
                    class="bg-white  h-56 p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-5 hover:border-indigo-200 transition-all">

                    <div
                        class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-slate-500 text-sm font-medium">Penggunaan Voucher</p>
                        <h4 class="text-2xl font-bold text-slate-800">
                            Rp {{ $totalUseVoucher ?? 0 }}
                        </h4>
                        <p class="text-emerald-500 text-xs font-bold mt-1">Total</p>
                    </div>
                </div>
            </div>

        </div>


        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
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

            <!-- Pagination Links -->
            @if ($vouchers->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50">
                    {{ $vouchers->links() }}
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 bg-white p-6 rounded-3xl border border-slate-100 shadow-sm min-h-[350px]">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-bold text-slate-800 text-lg">Statistik Transaksi Harian</h3>
                    <div class="text-xs text-slate-400">7 hari terakhir</div>
                </div>
                <div class="h-64">
                    <canvas id="dailyTransactionChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                <h3 class="font-bold text-slate-800 text-lg mb-6">Aktivitas Terkahir</h3>
                <div class="space-y-6">
                    @forelse ($transactions as $item)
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
                            <div class="ml-auto text-sm font-bold text-rose-500 truncate">Rp {{ $item->total_amount }}
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-slate-400 text-sm py-4">Belum ada transaksi</p>
                    @endforelse

                </div>
                <a href="{{ route('transaksi') }}" wire:navigate
                    class="block w-full text-center mt-8 py-3 bg-slate-50 hover:bg-slate-100 text-slate-600 text-sm font-bold rounded-xl transition-all">
                    View All Activity
                </a>
            </div>
        </div>
    </div>
</div>

@assets
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endassets

@script
<script>
    const ctx = document.getElementById('dailyTransactionChart');
    if (ctx) {
        const dailyLabels = {!! $dailyLabels !!};
        const dailyData = {!! $dailyTransactions !!};

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: dailyLabels,
                datasets: [{
                    label: 'Transaksi (Rp)',
                    data: dailyData,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#4f46e5',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            color: '#64748b',
                            font: { size: 12, weight: '600' }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(100, 116, 139, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#64748b',
                            font: { size: 11 }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#64748b',
                            font: { size: 11 }
                        }
                    }
                }
            }
        });
    }
</script>
@endscript
