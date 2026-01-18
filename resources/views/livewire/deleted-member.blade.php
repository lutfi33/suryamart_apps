<div x-data="{ open: false, openDelete: false, memberId: null }">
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
    {{-- Do your work, then step back. --}}

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-widest">
                        <th class="px-6 py-4 font-bold">ID Member</th>
                        <th class="px-6 py-4 font-bold">Nama Lengkap</th>
                        <th class="px-6 py-4 font-bold">Email</th>
                        <th class="px-6 py-4 font-bold">Telepon</th>
                        <th class="px-6 py-4 font-bold">Kategori</th>
                        <th class="px-6 py-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($members as $member)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-6 py-4 truncate font-mono font-medium text-pink-600">
                                {{ $member->id_voucher }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=random"
                                        class="w-8 h-8 rounded-full">
                                    <span class="font-bold text-slate-800 capitalize">{{ $member->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p>{{ $member->email }}</p>
                            </td>
                            </td>
                            <td class="px-6 py-4">
                                <a href="https://wa.e/+{{ $member->contact }}"
                                    class="hover:text-amber-500">+{{ $member->contact }}</a>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $member->categories === 'Gold' ? 'bg-amber-100 text-amber-600' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $member->categories }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button @click="open = true; memberId = {{ $member->id }}" title="Recovery Data"
                                        class="p-2 text-slate-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all">

                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 4v6h6M20 20v-6h-6M5 9a7 7 0 0112-2l3 3M19 15a7 7 0 01-12 2l-3-3" />
                                        </svg>
                                    </button>

                                    <button @click="openDelete = true; memberId = {{ $member->id }}"
                                        title="Hapus Permanen"
                                        class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all">

                                        <!-- Icon Trash -->
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400 italic">Data member tidak
                                ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4 px-6 pb-6">
                {{ $members->links() }}
            </div>
        </div>
    </div>
    <!-- Modal Delete Permanent -->
    <div x-show="openDelete" x-cloak x-transition
        class="fixed inset-0 z-50 flex items-center justify-center
           bg-black/40 backdrop-blur-sm">

        <div @click.outside="openDelete = false"
            class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-md border border-rose-200">

            <!-- Icon Warning -->
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01M5.07 19h13.86L12 5 5.07 19z" />
                    </svg>
                </div>

                <h2 class="text-lg font-bold text-rose-600">
                    Hapus Permanen
                </h2>
            </div>

            <p class="mt-4 text-sm text-slate-600">
                Data ini akan <b class="text-rose-600">dihapus secara permanen</b> dan
                <b>tidak dapat dikembalikan</b>.
                Apakah Anda yakin?
            </p>

            <div class="flex justify-end gap-3 mt-6">
                <button @click="openDelete = false"
                    class="px-4 py-2 text-sm rounded-lg text-slate-600 hover:bg-slate-100">
                    Batal
                </button>

                <button @click="$wire.deletePermanent(memberId); openDelete = false"
                    class="px-4 py-2 text-sm rounded-lg text-white bg-rose-600 hover:bg-rose-700 shadow">
                    Ya, Hapus Permanen
                </button>
            </div>
        </div>
    </div>

    {{-- modal recovery --}}
    <div x-show="open" x-cloak x-transition
        class="fixed inset-0 z-50 flex items-center justify-center
           bg-black/40 backdrop-blur-sm">

        <div @click.outside="open = false"
            class="bg-white/90 backdrop-blur-xl rounded-2xl shadow-xl p-6 w-full max-w-md border border-white/40">


            <h2 class="text-lg font-semibold text-slate-800">
                Konfirmasi Recovery
            </h2>

            <p class="mt-2 text-sm text-slate-600">
                Apakah Anda yakin ingin melakukan recovery data ini?
            </p>

            <div class="flex justify-end gap-3 mt-6">
                <button @click="open = false" class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-100 rounded-lg">
                    Batal
                </button>

                <button  @click="$wire.recover(memberId); open = false"
                    class="px-4 py-2 text-sm text-white bg-green-600 hover:bg-green-700 rounded-lg">
                    Ya, Recovery
                </button>
            </div>
        </div>
    </div>


</div>
