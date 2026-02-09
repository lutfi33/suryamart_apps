<div class="min-h-screen flex items-center justify-center bg-slate-100" x-data="otpForm()">

    <div class="w-full max-w-md p-8 bg-white rounded-3xl shadow-xl border border-slate-100">

        {{-- Header Icon --}}
        <div class="text-center mb-8">
            <div
                class="w-20 h-20 bg-rose-50 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-4 animate-bounce-slow">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h2 class="text-2xl font-black text-slate-800">Verifikasi Kode</h2>
            <p class="text-sm text-slate-500 mt-2 px-6">
                Masukkan 6 digit kode yang telah kami kirimkan ke WhatsApp
                <span class="font-bold text-slate-800">{{ $phoneNumber ?? '...' }}</span>
            </p>
        </div>

        <form wire:submit.prevent="verify">

            {{-- Input OTP Container --}}
            <div class="mb-8">
                <div class="flex justify-center gap-2 sm:gap-3">
                    @for ($i = 0; $i < 6; $i++)
                        <input type="text" maxlength="1" x-ref="input{{ $i }}"
                            x-model="digits[{{ $i }}]" @input="handleInput($event, {{ $i }})"
                            @keydown.backspace="handleBackspace($event, {{ $i }})"
                            @paste="handlePaste($event)"
                            class="w-12 h-14 sm:w-14 sm:h-16 text-center text-2xl font-bold bg-slate-50 border-2 rounded-xl focus:bg-white focus:ring-4 focus:ring-rose-500/20 outline-none transition-all
                            {{ $errors->has('otp') ? 'border-rose-500 text-rose-600' : 'border-slate-200 text-slate-800 focus:border-rose-500' }}">
                    @endfor
                </div>
                @error('otp')
                    <p class="text-rose-500 text-xs font-bold text-center mt-3 animate-pulse">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Tombol Verifikasi --}}
            <button type="submit"
                class="w-full py-4 bg-rose-600 text-white rounded-2xl font-bold text-lg shadow-lg shadow-rose-600/20 hover:bg-rose-700 hover:shadow-xl transition-all active:scale-95 flex justify-center items-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed"
                wire:loading.attr="disabled">

                <span wire:loading.remove>Verifikasi Akun</span>

                <div wire:loading class="flex items-center gap-2">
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

        @if (session()->has('message'))
            <div class="p-4 mb-4 text-sm mt-4 text-green-700 bg-green-100 rounded-2xl">
                {{ session('message') }}
            </div>
        @endif
        @if (session()->has('error'))
            <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-2xl">
                {{ session('error') }}
            </div>
        @endif

        {{-- Timer Resend --}}
        <div class="mt-8 text-center" x-data="{ timer: 60, canResend: false }" x-init="setInterval(() => {
            if (timer > 0) timer--;
            else canResend = true;
        }, 1000)">
            <p class="text-sm text-slate-500" x-show="!canResend">
                Kirim ulang kode dalam <span class="font-bold text-slate-800" x-text="timer + 's'"></span>
            </p>

            <button type="button" x-show="canResend" wire:click="resendCode"
                class="text-sm font-bold text-rose-600 hover:text-rose-800 hover:underline transition-all">
                Kirim Ulang Kode
            </button>
        </div>

    </div>

    @if ($showResetModal)
        <div class="fixed inset-0 z-[999] flex items-center justify-center p-4">

            {{-- Backdrop Gelap --}}
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

            {{-- Konten Modal --}}
            <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 animate-fade-in-up">

                {{-- Header Modal --}}
                <div class="text-center mb-6">
                    <div
                        class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-black text-slate-800">Buat Password Baru</h3>
                    <p class="text-sm text-slate-500 mt-2">Kode terverifikasi! Silakan buat password baru Anda.</p>
                </div>

                {{-- Form Reset Password --}}
                <form wire:submit.prevent="resetPassword">

                    {{-- Input Password Baru --}}
                    <div class="mb-4" x-data="{ show: false }">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Password Baru</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" wire:model="newPassword"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-4 pr-12 focus:ring-2 focus:ring-emerald-500 outline-none transition-all"
                                placeholder="Minimal 6 karakter">

                            <button type="button" @click="show = !show"
                                class="absolute right-0 top-0 h-full px-4 text-slate-400 hover:text-emerald-600">
                                <svg x-show="!show" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="show" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" style="display:none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        @error('newPassword')
                            <span class="text-rose-500 text-xs font-bold mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Input Konfirmasi Password --}}
                    <div class="mb-6" x-data="{ show: false }">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Konfirmasi Password</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" wire:model="newPassword_confirmation"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 pl-4 pr-12 focus:ring-2 focus:ring-emerald-500 outline-none transition-all"
                                placeholder="Ulangi password baru">

                            <button type="button" @click="show = !show"
                                class="absolute right-0 top-0 h-full px-4 text-slate-400 hover:text-emerald-600">
                                <svg x-show="!show" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="show" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" style="display:none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Tombol Simpan --}}
                    <button type="submit" wire:loading.attr="disabled"
                        class="w-full py-3.5 bg-emerald-600 text-white rounded-xl font-bold shadow-lg shadow-emerald-600/20 hover:bg-emerald-700 transition-all active:scale-95 flex justify-center items-center gap-2">

                        <span wire:loading.remove wire:target="resetPassword">Simpan Password Baru</span>

                        <span wire:loading wire:target="resetPassword" class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Menyimpan...
                        </span>
                    </button>

                </form>
            </div>
        </div>
    @endif
</div>

{{-- Script Logic AlpineJS untuk Input --}}
<script>
    function otpForm() {
        return {
            digits: ['', '', '', '', '', ''],

            // Saat user mengetik angka
            handleInput(e, index) {
                const input = e.target;
                // Hanya izinkan angka
                input.value = input.value.replace(/[^0-9]/g, '');
                this.digits[index] = input.value;

                if (input.value.length === 1) {
                    // Pindah ke kotak selanjutnya
                    if (index < 5) {
                        this.$refs['input' + (index + 1)].focus();
                    } else {
                        // Jika sudah digit terakhir, update Livewire & Blur
                        input.blur();
                        this.syncToLivewire();
                    }
                }
            },

            // Saat user menekan backspace
            handleBackspace(e, index) {
                if (e.target.value.length === 0 && index > 0) {
                    this.$refs['input' + (index - 1)].focus();
                }
                this.digits[index] = '';
            },

            // Saat user melakukan Paste (Ctrl+V)
            handlePaste(e) {
                e.preventDefault();
                const pasteData = e.clipboardData.getData('text').replace(/[^0-9]/g, '').slice(0, 6);

                if (pasteData) {
                    pasteData.split('').forEach((char, i) => {
                        this.digits[i] = char;
                    });
                    // Focus ke input terakhir yang terisi
                    const lastIndex = Math.min(pasteData.length, 5);
                    this.$refs['input' + (lastIndex === 6 ? 5 : lastIndex)].focus();
                    this.syncToLivewire();
                }
            },

            // Kirim gabungan string ke Livewire Property 'otp'
            syncToLivewire() {
                const code = this.digits.join('');
                if (code.length === 6) {
                    @this.set('otp', code);
                }
            }
        }
    }
</script>
