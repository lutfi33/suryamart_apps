<?php

use App\Http\Controllers\TransactionPrintController;
use App\Livewire\Attendance;
use App\Livewire\Auth\Login;
use App\Livewire\Categories;
use App\Livewire\CreateVoucher;
use App\Livewire\DeletedMember;
use App\Livewire\DeletedVoucher;
use App\Livewire\Evoucher;
use App\Livewire\Forgetpassword;
use App\Livewire\Layouts\Dashboard;
use App\Livewire\ManageVoucher;
use App\Livewire\Member;
use App\Livewire\MyTransaction;
use App\Livewire\Profile;
use App\Livewire\Setting;
use App\Livewire\Statistik;
use App\Livewire\Transaction;
use App\Livewire\UpdateDataMember;
use App\Livewire\UserAttendance;
use App\Livewire\VerificationCodeReset;
use App\Livewire\Voucher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
// Route::get('/', function () {
//     return view('welcome');
// });

// Halaman untuk Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/', Login::class)->name('login');
    Route::get('/reset-password', Forgetpassword::class)->name('forget');
    Route::get('/verification-password/{contact}', VerificationCodeReset::class)->name('verificationCode');
});
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/logout', function (Request $request) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    })->name('logout');

    // ROLE USERS
    Route::middleware(['role:cashier'])->group(function () {
        Route::get('/voucher', Voucher::class)->name('voucher');
        Route::get('/user-attendance', UserAttendance::class)->name('cashier.attendance');
    });
    // ROLE USERS
    Route::middleware(['role:users'])->group(function () {
        Route::get('/statistik', Statistik::class)->name('statistik');
        Route::get('/my-transaction', MyTransaction::class)->name('transaksi');
        Route::get('/transactions_user/print', [TransactionPrintController::class, 'printUser'])->name('transactions.printUser');
    });
    // ROLE SUPERUSER
    Route::middleware(['role:superuser'])->group(function () {
        Route::get('/e-voucher', Evoucher::class)->name('evoucher');
        Route::get('/e-voucher-deleted', DeletedVoucher::class)->name('evoucher-deleted');
        Route::get('/categories-setting', Categories::class)->name('categories');
        Route::get('/sp-transaksi', Transaction::class)->name('lp.transaksi');
        Route::get('/setting', Setting::class)->name('setting');
        Route::get('/attendace', Attendance::class)->name('attendace');
        Route::get('/add-voucher-new', CreateVoucher::class)->name('vouchers.create');
        Route::get('/e-voucher/{id}/manage-voucher', ManageVoucher::class)->name('evoucher.manage');
        Route::get('/transactions/print', [TransactionPrintController::class, 'print'])->name('transactions.print');
    });

    Route::get('/member/{id}/updata-data-user', UpdateDataMember::class)->name('cashier.edit');
    Route::get('/member', Member::class)->name('member');
    Route::get('/deleted-member', DeletedMember::class)->name('deleted.member');
    Route::get('/member/{id}/updata-data', UpdateDataMember::class)->name('member.edit');
    // Rute Profile (Bisa diakses semua role)
    Route::get('/profile', Profile::class)->name('profile');
});
// Route::get('/', Dashboard::class)->name('dashboard');
