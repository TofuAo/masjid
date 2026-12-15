<?php

use App\Livewire\Admin\PendingRegistrations;
use App\Livewire\Admin\Users;
use App\Livewire\Attendance\Index as AttendanceIndex;
use App\Livewire\Auth\ChangePassword;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\TeacherRegister;
use App\Livewire\Classes\Form as ClassForm;
use App\Livewire\Classes\Index as ClassIndex;
use App\Http\Controllers\ToyyibPayCallbackController;
use App\Http\Controllers\ExportController;
use App\Livewire\Admin\AuditLogPage;
use App\Livewire\Admin\SettingsPage;
use App\Livewire\Announcements\Index as AnnouncementIndex;
use App\Livewire\Azan;
use App\Livewire\Checkin\Index as CheckinIndex;
use App\Livewire\Contact;
use App\Livewire\Dashboard;
use App\Livewire\Help;
use App\Livewire\Notifications\Index as NotificationIndex;
use App\Livewire\Reports\Index as ReportIndex;
use App\Livewire\Resit\Index as ResitIndex;
use App\Livewire\Weather;
use App\Livewire\Fees\Gateway as FeeGateway;
use App\Livewire\Fees\Index as FeeIndex;
use App\Livewire\Fees\Pay as FeePay;
use App\Livewire\Fees\PaymentReturn;
use App\Livewire\Fees\Receipt as FeeReceipt;
use App\Livewire\Results\Entry as ResultEntry;
use App\Livewire\Results\ExamForm;
use App\Livewire\Results\Exams;
use App\Livewire\Results\Grades;
use App\Livewire\Results\Index as ResultIndex;
use App\Livewire\Profile;
use App\Livewire\Students\Form as StudentForm;
use App\Livewire\Students\Index as StudentIndex;
use App\Livewire\Teachers\Form as TeacherForm;
use App\Livewire\Teachers\Index as TeacherIndex;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/log-masuk');

Route::get('/bahasa/{lang}', function (Request $request, string $lang) {
    abort_unless(in_array($lang, ['ms', 'en'], true), 404);
    $request->session()->put('locale', $lang);

    return redirect()->back(fallback: route('login'));
})->name('locale');

// ToyyibPay posts here (no login, CSRF-exempt). The controller re-checks with ToyyibPay.
Route::post('/toyyibpay/callback', ToyyibPayCallbackController::class)->name('toyyibpay.callback');

Route::middleware('guest')->group(function () {
    Route::get('/log-masuk', Login::class)->name('login');
    Route::get('/daftar', Register::class)->name('register');
    Route::get('/daftar-guru', TeacherRegister::class)->name('register.teacher');
    Route::get('/lupa-kata-laluan', ForgotPassword::class)->name('password.request');
    Route::get('/tetapkan-semula/{token}', ResetPassword::class)->name('password.reset');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');

    Route::get('/tukar-kata-laluan', ChangePassword::class)->name('password.change');
    Route::get('/utama', Dashboard::class)->name('dashboard');
    Route::get('/profil', Profile::class)->name('profile');

    Route::middleware('role:admin')->group(function () {
        Route::get('/pendaftaran', PendingRegistrations::class)->name('registrations');
        Route::get('/semua-pengguna', Users::class)->name('users');
    });

    // Pages that need an approved account
    Route::middleware('approved')->group(function () {
        Route::middleware('role:admin')->group(function () {
            Route::get('/pelajar/baru', StudentForm::class)->name('students.create');
            Route::get('/guru/baru', TeacherForm::class)->name('teachers.create');
            Route::get('/kelas/baru', ClassForm::class)->name('classes.create');
        });

        Route::middleware('role:admin,pic,teacher')->group(function () {
            Route::get('/pelajar', StudentIndex::class)->name('students');
            Route::get('/pelajar/{id}', StudentForm::class)->whereNumber('id')->name('students.show');
            Route::get('/kelas', ClassIndex::class)->name('classes');
            Route::get('/kelas/{id}', ClassForm::class)->whereNumber('id')->name('classes.show');
        });

        Route::middleware('role:admin,pic')->group(function () {
            Route::get('/guru', TeacherIndex::class)->name('teachers');
            Route::get('/guru/{id}', TeacherForm::class)->whereNumber('id')->name('teachers.show');
        });

        Route::get('/kehadiran', AttendanceIndex::class)->name('attendance');

        // Fees
        Route::get('/yuran/kembali', PaymentReturn::class)->name('fees.return');
        Route::get('/yuran/{id}/resit', FeeReceipt::class)->whereNumber('id')->name('fees.receipt');
        Route::middleware('role:admin,pic,ib,student')->get('/yuran', FeeIndex::class)->name('fees');
        Route::middleware('role:student')->get('/yuran/{id}/bayar', FeePay::class)->whereNumber('id')->name('fees.pay');
        Route::middleware('role:admin')->get('/tetapan-toyyibpay', FeeGateway::class)->name('toyyibpay');

        // Reports, retakes, announcements, notifications, check-in, weather, prayer times
        Route::middleware('role:admin,pic,teacher,ib')->group(function () {
            Route::get('/laporan', ReportIndex::class)->name('reports');
            Route::get('/laporan/csv', [ExportController::class, 'report'])->name('reports.csv');
        });
        Route::middleware('role:admin,pic,student')->get('/ulangan', ResitIndex::class)->name('resit');
        Route::get('/pengumuman', AnnouncementIndex::class)->name('announcements');
        Route::get('/notifikasi', NotificationIndex::class)->name('notifications');
        Route::middleware('role:admin,pic,teacher')->get('/daftar-masuk', CheckinIndex::class)->name('checkin');
        Route::middleware('role:admin')->group(function () {
            Route::get('/daftar-masuk/csv', [ExportController::class, 'checkin'])->name('checkin.csv');
            Route::get('/log-audit', AuditLogPage::class)->name('audit');
            Route::get('/tetapan', SettingsPage::class)->name('settings');
        });
        Route::get('/cuaca', Weather::class)->name('weather');
        Route::get('/waktu-solat', Azan::class)->name('azan');
        Route::get('/hubungi-kami', Contact::class)->name('contact');
        Route::get('/bantuan', Help::class)->name('help');

        // Exams and results
        Route::middleware('role:admin,pic,teacher,student')->get('/keputusan', ResultIndex::class)->name('results');
        Route::middleware('role:admin')->group(function () {
            Route::get('/keputusan/gred', Grades::class)->name('results.grades');
            Route::get('/peperiksaan/baru', ExamForm::class)->name('exams.create');
            Route::get('/peperiksaan/{id}', ExamForm::class)->whereNumber('id')->name('exams.edit');
        });
        Route::middleware('role:admin,pic,teacher')->get('/peperiksaan', Exams::class)->name('exams');
        Route::middleware('role:admin,teacher')->get('/peperiksaan/{id}/markah', ResultEntry::class)->whereNumber('id')->name('results.entry');
    });
});