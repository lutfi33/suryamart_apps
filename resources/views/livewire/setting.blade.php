<div class="space-y-8" x-data="{ activeTab: 'users', editMode: false, showDeleteModal: false, deleteId: null, deleteEmployee: null, showDeleteModalEmployee: false }">
    <x-slot name="title">Settings & User Management</x-slot>
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="mb-4 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl shadow-sm">

            <div class="flex-shrink-0 w-8 h-8 bg-emerald-500 text-white rounded-full flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <div class="flex-1">
                <p class="text-sm font-bold text-emerald-900">Berhasil!</p>
                <p class="text-xs text-emerald-700">{{ session('success') }}</p>
            </div>

            <button @click="show = false" class="text-emerald-400 hover:text-emerald-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif
    {{-- Notifikasi Error --}}
    @if (session()->has('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="mb-4 flex items-center gap-3 p-4 bg-rose-50 border border-rose-100 rounded-2xl shadow-sm">

            <div class="flex-shrink-0 w-8 h-8 bg-rose-500 text-white rounded-full flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div class="flex-1">
                <p class="text-sm font-bold text-rose-900">Gagal!</p>
                <p class="text-xs text-rose-700 font-medium">{{ session('error') }}</p>
            </div>

            <button @click="show = false" class="text-rose-400 hover:text-rose-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex bg-slate-200/50 p-1 rounded-2xl w-fit">
            <button @click="activeTab = 'users'"
                :class="activeTab === 'users' ? 'bg-white text-rose-600 shadow-md' : 'text-slate-500 hover:text-slate-700'"
                class="flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-bold transition-all">
                {{-- <x-icon name="users" class="w-4 h-4" /> --}}
                Manajemen Pengguna
            </button>
            <button @click="activeTab = 'roles'"
                :class="activeTab === 'roles' ? 'bg-white text-rose-600 shadow-md' : 'text-slate-500 hover:text-slate-700'"
                class="flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-bold transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                Hak Akses (Roles)
            </button>
        </div>

        <button @click="$dispatch('open-user-modal')"
            class="flex items-center gap-2 px-5 py-2.5 cursor-pointer bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold shadow-lg shadow-rose-600/20 transition-all active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah User Baru
        </button>

        <template x-teleport="body">
            <div x-data="{ open: false }" x-show="open" @open-user-modal.window="open = true"
                @close-modal.window="open = false" x-cloak
                class="fixed inset-0 z-[999] flex items-center justify-center p-4">

                <div x-show="open" x-transition.opacity @click="open = false"
                    class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

                <div x-show="open" x-transition:enter="transition ease-out duration-300 transform"
                    x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                    class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden">

                    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <div>
                            <h3 class="text-xl font-bold text-slate-800">Registrasi User</h3>
                            <p class="text-xs text-slate-500">Isi informasi lengkap untuk membuat akun baru.</p>
                        </div>
                        <button @click="open = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form wire:submit="save" class="p-8 space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama
                                    Lengkap</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </span>
                                    <input type="text" wire:model="name"
                                        class="w-full pl-10 bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 outline-none transition-all @error('name') border-rose-500 @enderror"
                                        placeholder="Masukkan nama lengkap">
                                </div>
                                @error('name')
                                    <span class="text-rose-500 text-[10px] font-bold mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Alamat
                                    Email</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </span>
                                    <input type="email" wire:model="email"
                                        class="w-full pl-10 bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 outline-none transition-all @error('email') border-rose-500 @enderror"
                                        placeholder="user@example.com">
                                </div>
                                @error('email')
                                    <span class="text-rose-500 text-[10px] font-bold mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">
                                    No WhatsApp
                                </label>

                                <div class="relative flex items-center">
                                    <span
                                        class="absolute left-3 text-sm text-slate-800 font-semibold pointer-events-none">
                                        +62
                                    </span>

                                    <input type="number" wire:model="no_wa"
                                        class="w-full pl-12 bg-slate-50 border border-slate-300 rounded-xl p-2 text-sm focus:ring-pink-500
                            @error('no_wa') border-red-500 @enderror"
                                        placeholder="8123456789" />
                                </div>

                                @error('no_wa')
                                    <span class="text-rose-500 text-[10px]">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="md:col-span-1">
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Password</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                    </span>
                                    <input type="password" wire:model="password"
                                        class="w-full pl-10 bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 outline-none transition-all @error('password') border-rose-500 @enderror"
                                        placeholder="Min. 8 karakter">
                                </div>
                                @error('password')
                                    <span class="text-rose-500 text-[10px] font-bold mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Role Akses</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                    </span>
                                    <select wire:model="role"
                                        class="w-full pl-10 bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 outline-none transition-all appearance-none @error('role') border-rose-500 @enderror">
                                        <option default>Choose</option>
                                        <option value="cashier">Cashier (Kasir)</option>
                                        <option value="superuser">Superuser (Admin)</option>
                                    </select>
                                    <span
                                        class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </span>
                                </div>
                                @error('role')
                                    <span class="text-rose-500 text-[10px] font-bold mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                        <div class="flex gap-4 pt-4 border-t border-slate-50 mt-4">
                            <button type="submit" wire:loading.attr="disabled"
                                class="flex-1 bg-rose-600 cursor-pointer text-white py-3 rounded-xl font-bold hover:bg-rose-700 transition-all">
                                <span wire:loading.remove>Simpan</span>
                                <span wire:loading>Memproses...</span>
                            </button>
                            <button type="button" @click="open = false"
                                class="flex-1 bg-slate-100 text-slate-600 py-3 rounded-xl font-bold hover:bg-slate-200 transition-all">
                                Batal
                            </button>

                        </div>
                    </form>

                </div>
            </div>
        </template>
    </div>

    <div x-show="activeTab === 'users'" x-transition:enter.duration.400ms>
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-50 flex flex-col md:flex-row gap-4 justify-between items-center">
                <h3 class="font-bold text-slate-800">Daftar Pengguna Sistem</h3>
            </div>
            <table class="w-full text-left">
                <thead class="bg-slate-50/50 text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <tr>
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Telp</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Terdaftar</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm">
                    @foreach ($member as $item)
                        <tr class="hover:bg-slate-50/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=Admin+User&background=random"
                                        class="w-9 h-9 rounded-full shadow-sm">
                                    <div>
                                        <p class="font-bold text-slate-800">{{ $item->name }}</p>
                                        <p class="text-xs text-slate-400 tracking-tight">{{ $item->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 px-4">
                                <p>+{{ $item->contact }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-black uppercase tracking-tighter">{{ $item->role }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span class="text-xs font-bold text-emerald-600 uppercase">Aktif</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-500 text-xs">{{ $item->created_at }}</td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <button wire:click="edit({{ $item->id }})"
                                        class="p-2 text-slate-400 cursor-pointer hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>

                                    <button
                                        @click="deleteEmployee = {{ $item->id }}; showDeleteModalEmployee = true"
                                        class="p-2 text-slate-400 cursor-pointer hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all"
                                        title="Hapus User">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


        {{-- table employee --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 mt-4 overflow-hidden">
            <div class="p-6 border-b border-slate-50 flex flex-col md:flex-row gap-4 justify-between items-center">
                <h3 class="font-bold text-slate-800">Daftar Karyawan Toko</h3>
                <button @click="$dispatch('open-employee-modal')"
                    class="flex items-center gap-2 px-5 py-2.5 cursor-pointer bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold shadow-lg shadow-rose-600/20 transition-all active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Karyawan Baru
                </button>
            </div>

            <table class="w-full text-left">
                <thead class="bg-slate-50/50 text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <tr>
                        <th class="px-6 py-4">Id</th>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm">
                    @foreach ($employee as $item)
                        <tr class="hover:bg-slate-50/30 transition-colors">
                            <td class="px-6 py-4">
                                {{ $item->id_card }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=Admin+User&background=random"
                                        class="w-9 h-9 rounded-full shadow-sm">
                                    <div>
                                        <p class="font-bold text-slate-800">{{ $item->name }}</p>
                                        <p class="text-xs text-slate-400 tracking-tight">{{ $item->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-black uppercase tracking-tighter">{{ $item->role }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span class="text-xs font-bold text-emerald-600 uppercase">Aktif</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <button wire:click="editEmployee({{ $item->id }})"
                                        class="p-2 text-slate-400 cursor-pointer hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>

                                    <button
                                        @click="deleteEmployee = {{ $item->id }}; showDeleteModalEmployee = true"
                                        class="p-2 text-slate-400 cursor-pointer hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all"
                                        title="Hapus User">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- modal employee --}}
        <template x-teleport="body">
            <div x-data="{ open: false }" x-show="open" x-on:open-employee-modal.window="open = true"
                x-on:close-modal.window="open = false" x-cloak
                class="fixed inset-0 z-[999] flex items-center justify-center p-4">

                <div x-show="open" x-transition.opacity @click="open = false"
                    class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

                <div x-show="open" x-transition:enter="transition ease-out duration-300 transform"
                    x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                    class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden">

                    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <div>
                            <h3 class="text-xl font-bold text-slate-800">Registrasi Karyawan</h3>
                            <p class="text-xs text-slate-500">Isi informasi lengkap untuk membuat akun baru.</p>
                        </div>
                        <button @click="open = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form wire:submit="save_employee" class="p-8 space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">ID CARD</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </span>
                                    <input type="number" wire:model="id_card_employee"
                                        class="w-full pl-10 bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 outline-none transition-all @error('id_card_employee') border-rose-500 @enderror"
                                        placeholder="Scan Kartu">
                                </div>
                                @error('id_card_employee')
                                    <span
                                        class="text-rose-500 text-[10px] font-bold mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama
                                    Lengkap</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </span>
                                    <input type="text" wire:model="name_employee"
                                        class="w-full pl-10 bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 outline-none transition-all @error('name_employee') border-rose-500 @enderror"
                                        placeholder="Masukkan nama lengkap">
                                </div>
                                @error('name_employee')
                                    <span
                                        class="text-rose-500 text-[10px] font-bold mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Role</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                    </span>
                                    <select wire:model="role_employee"
                                        class="w-full pl-10 bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-rose-500 outline-none transition-all appearance-none @error('role_employee') border-rose-500 @enderror">
                                        <option default>Choose</option>
                                        <option value="cashier">Cashier (Kasir)</option>
                                        <option value="pramuniaga">Pramuniaga</option>
                                    </select>
                                    <span
                                        class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </span>
                                </div>
                                @error('role')
                                    <span
                                        class="text-rose-500 text-[10px] font-bold mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                        <div class="flex gap-4 pt-4 border-t border-slate-50 mt-4">
                            <button type="submit" wire:loading.attr="disabled"
                                class="flex-1 bg-rose-600 cursor-pointer text-white py-3 rounded-xl font-bold hover:bg-rose-700 transition-all">
                                <span wire:loading.remove>Simpan</span>
                                <span wire:loading>Memproses...</span>
                            </button>
                            <button type="button" @click="open = false"
                                class="flex-1 bg-slate-100 text-slate-600 py-3 rounded-xl font-bold hover:bg-slate-200 transition-all">
                                Batal
                            </button>

                        </div>
                    </form>

                </div>
            </div>
        </template>
    </div>

    <div x-show="activeTab === 'roles'" x-transition:enter.duration.400ms x-cloak>
        <div>
            <h5 class="font-bold">Role Cashier</h5>
            <ul>
                <li>Dapat melakukan penutkaran voucher</li>
                <li>Dapat melihat daftar member</li>
            </ul>
            <h5 class="font-bold mt-2">Role Superuser</h5>
            <ul>
                <li>All Fitur</li>
            </ul>
        </div>
    </div>

    {{-- datele data employee --}}
    <template x-teleport="body">
        <div x-show="showDeleteModalEmployee" x-cloak
            class="fixed inset-0 z-[1000] flex items-center justify-center p-4">

            <div x-show="showDeleteModalEmployee" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" @click="showDeleteModalEmployee = false"
                class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"></div>

            <div x-show="showDeleteModalEmployee"
                x-transition:enter="transition ease-out duration-300 cubic-bezier(0.34, 1.56, 0.64, 1)"
                x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90"
                class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl p-6 text-center overflow-hidden">

                <div
                    class="absolute top-0 left-1/2 -translate-x-1/2 -mt-10 w-40 h-40 bg-rose-50 rounded-full blur-3xl opacity-50 pointer-events-none">
                </div>

                <div class="relative mx-auto w-20 h-20 bg-rose-50 rounded-full flex items-center justify-center mb-6">
                    <div
                        class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center animate-pulse">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                </div>

                <h3 class="text-xl font-black text-slate-800 mb-2">Hapus Pengguna Ini?</h3>
                <p class="text-sm text-slate-500 leading-relaxed mb-8">
                    Tindakan ini <span class="text-rose-600 font-bold">permanen</span> dan tidak dapat dibatalkan.
                    Semua data terkait (voucher/saldo) juga akan dihapus.
                </p>

                <div class="grid grid-cols-2 gap-3">
                    <button @click="showDeleteModalEmployee = false"
                        class="py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold transition-colors">
                        Batal
                    </button>

                    <button @click="$wire.deleteItemEmployee(deleteEmployee); showDeleteModalEmployee = false"
                        class="relative py-3 px-4 cursor-pointer bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold shadow-lg shadow-rose-600/20 transition-all active:scale-95 overflow-hidden">
                        Hapus Sekarang
                    </button>
                </div>
            </div>
        </div>
    </template>
    {{-- delete data member --}}
    <template x-teleport="body">
        <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-[1000] flex items-center justify-center p-4">

            <div x-show="showDeleteModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" @click="showDeleteModal = false"
                class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"></div>

            <div x-show="showDeleteModal"
                x-transition:enter="transition ease-out duration-300 cubic-bezier(0.34, 1.56, 0.64, 1)"
                x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90"
                class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl p-6 text-center overflow-hidden">

                <div
                    class="absolute top-0 left-1/2 -translate-x-1/2 -mt-10 w-40 h-40 bg-rose-50 rounded-full blur-3xl opacity-50 pointer-events-none">
                </div>

                <div class="relative mx-auto w-20 h-20 bg-rose-50 rounded-full flex items-center justify-center mb-6">
                    <div
                        class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center animate-pulse">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                </div>

                <h3 class="text-xl font-black text-slate-800 mb-2">Hapus Pengguna Ini?</h3>
                <p class="text-sm text-slate-500 leading-relaxed mb-8">
                    Tindakan ini <span class="text-rose-600 font-bold">permanen</span> dan tidak dapat dibatalkan.
                    Semua data terkait (voucher/saldo) juga akan dihapus.
                </p>

                <div class="grid grid-cols-2 gap-3">
                    <button @click="showDeleteModal = false"
                        class="py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold transition-colors">
                        Batal
                    </button>

                    <button @click="$wire.delete(deleteId); showDeleteModal = false"
                        class="relative py-3 px-4 cursor-pointer bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold shadow-lg shadow-rose-600/20 transition-all active:scale-95 overflow-hidden">
                        Hapus Sekarang
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
