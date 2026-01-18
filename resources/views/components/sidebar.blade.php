<aside id="sidebar" x-cloak
    class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0f172a] text-slate-300 transform transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-0"
    :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'">

    <div class="h-full flex flex-col">
        <div class="p-6 flex items-center justify-between border-b border-slate-800">
            <div class="flex items-center gap-3">
                <img src="{{ asset('/img/logo-white.png') }}" class="w-32" alt="Logo">
            </div>
            <button @click="mobileMenuOpen = false" class="md:hidden text-slate-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto custom-scrollbar">

             <div class="px-6 py-4 flex items-center gap-3 border-b border-slate-700/50 mb-4">
                    <img src="https://ui-avatars.com/api/?name=Sarah+Johnson&background=random"
                        class="w-10 h-10 rounded-full border border-slate-300 shadow-sm">
                    <div class="overflow-hidden">
                        <p class="text-sm font-semibold capitalize text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500 capitalize">{{ Auth::user()->role }}</p>
                    </div>
                </div>

            @if (auth()->user()->role === 'superuser')
                <div class="pt-4 pb-2">
                    <span class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Admin Panel</span>
                </div>
                <x-sidebar-link href="{{ route('evoucher') }}" :active="request()->routeIs('evoucher')" icon="member">
                    E-Voucher
                </x-sidebar-link>
                <x-sidebar-link href="{{ route('lp.transaksi') }}" :active="request()->routeIs('lp.transaksi')" icon="transaction">
                    Transaksi
                </x-sidebar-link>
                <x-sidebar-link href="{{ route('member') }}" :active="request()->routeIs('member')" icon="member">
                    Member
                </x-sidebar-link>
                <x-sidebar-link href="{{ route('attendace') }}" :active="request()->routeIs('attendace')" icon="page-attendance">
                    Attendance
                </x-sidebar-link>
                <x-sidebar-link href="{{ route('setting') }}" :active="request()->routeIs('setting')" icon="setting">
                    Settings
                </x-sidebar-link>
            @endif

            @if (auth()->user()->role === 'users')
                <div class="pt-4 pb-2">
                    <span class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Menu Utama</span>
                </div>
                <x-sidebar-link href="{{ route('statistik') }}" :active="request()->routeIs('statistik')" icon="dashboard">
                    Statistik
                </x-sidebar-link>
                <x-sidebar-link href="{{ route('transaksi') }}" :active="request()->routeIs('transaksi')" icon="transaction">
                    Transaksi
                </x-sidebar-link>
            @endif


            @if (auth()->user()->role === 'cashier')
                <div class="pt-4 pb-2">
                    <span class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Menu Utama</span>
                </div>
                <x-sidebar-link href="{{ route('voucher') }}" :active="request()->routeIs('voucher')" icon="voucher">
                    Voucher
                </x-sidebar-link>
                <x-sidebar-link href="{{ route('user.member') }}" :active="request()->routeIs('user.member')" icon="member">
                    Member
                </x-sidebar-link>
                <x-sidebar-link href="{{ route('cashier.attendance') }}" :active="request()->routeIs('cashier.attendance')" icon="attendance">
                    Presensi
                </x-sidebar-link>
            @endif

        </nav>
    </div>
</aside>
