
<?php

use App\Http\Controllers\CounselorAuthController;
use App\Http\Controllers\CounselorDashboardController;
use App\Http\Controllers\CounselorManagementController;
use App\Http\Controllers\StudentSessionController;
use Illuminate\Support\Facades\Route;

// Sisi Siswa (Mode Anonim)
Route::get('/', [StudentSessionController::class, 'home'])->name('home');
Route::post('/sesi/mulai', [StudentSessionController::class, 'start'])->name('sesi.start');
Route::get('/room', [StudentSessionController::class, 'room'])->name('sesi.room');
Route::get('/room/messages', [StudentSessionController::class, 'messages'])->name('sesi.messages');
Route::post('/room/messages', [StudentSessionController::class, 'sendMessage'])->name('sesi.send');
Route::post('/room/selesai', [StudentSessionController::class, 'finish'])->name('sesi.finish');
Route::post('/room/quick-exit', [StudentSessionController::class, 'quickExit'])->name('sesi.quick_exit');

Route::get('/feedback', [StudentSessionController::class, 'feedbackForm'])->name('sesi.feedback');
Route::post('/feedback', [StudentSessionController::class, 'storeFeedback'])->name('sesi.feedback.store');

// Media chat privat (hanya siswa pemilik sesi atau konselor yang login)
Route::get('/media/{message}', [StudentSessionController::class, 'showMedia'])->name('chat.media');

// Auth Peer Counselor
Route::prefix('konselor')->name('konselor.')->group(function () {
    Route::get('/login', [CounselorAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CounselorAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [CounselorAuthController::class, 'logout'])->name('logout');

    // Area Terproteksi Konselor
    Route::middleware('auth:konselor')->group(function () {
        Route::get('/dashboard', [CounselorDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/sesi-list', [CounselorDashboardController::class, 'sessionsList'])->name('sesi.list');
        Route::post('/status', [CounselorDashboardController::class, 'updateStatus'])->name('status');

        Route::get('/sesi/{sesi}/messages', [CounselorDashboardController::class, 'messages'])->name('sesi.messages');
        Route::post('/sesi/{sesi}/claim', [CounselorDashboardController::class, 'claimSesi'])->name('sesi.claim');
        Route::post('/sesi/{sesi}/extend', [CounselorDashboardController::class, 'extendTimer'])->name('sesi.extend');
        Route::post('/sesi/{sesi}/messages', [CounselorDashboardController::class, 'sendMessage'])->name('sesi.send');
        Route::post('/sesi/{sesi}/selesai', [CounselorDashboardController::class, 'finishSesi'])->name('sesi.finish');

        Route::get('/riwayat', [CounselorDashboardController::class, 'riwayat'])->name('riwayat');
        Route::get('/sesi/{sesi}/catatan', [CounselorDashboardController::class, 'catatan'])->name('catatan');
        Route::post('/sesi/{sesi}/catatan', [CounselorDashboardController::class, 'storeCatatan'])->name('catatan.store');

        Route::get('/sesi/{sesi}/rujukan', [CounselorDashboardController::class, 'rujukan'])->name('rujukan');
        Route::post('/sesi/{sesi}/rujukan', [CounselorDashboardController::class, 'storeRujukan'])->name('rujukan.store');

        // Fitur Manajemen Admin (Quick Replies, Tracking Rujukan BK, Rekap Feedback, Profil)
        Route::get('/quick-replies', [CounselorManagementController::class, 'quickReplies'])->name('quick_replies');
        Route::post('/quick-replies', [CounselorManagementController::class, 'storeQuickReply'])->name('quick_replies.store');
        Route::put('/quick-replies/{template}', [CounselorManagementController::class, 'updateQuickReply'])->name('quick_replies.update');
        Route::delete('/quick-replies/{template}', [CounselorManagementController::class, 'destroyQuickReply'])->name('quick_replies.destroy');

        Route::get('/rujukan-bk', [CounselorManagementController::class, 'rujukanList'])->name('rujukan_list');
        Route::patch('/rujukan-bk/{rujukan}', [CounselorManagementController::class, 'updateRujukanStatus'])->name('rujukan_list.update');

        Route::get('/feedback', [CounselorManagementController::class, 'feedbackList'])->name('feedback_list');
        Route::get('/laporan', [CounselorManagementController::class, 'laporan'])->name('laporan');

        Route::get('/profil', [CounselorManagementController::class, 'profil'])->name('profil');
        Route::put('/profil', [CounselorManagementController::class, 'updateProfil'])->name('profil.update');
    });
});
