<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\RtController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PendudukController;
use App\Http\Controllers\Admin\KriteriaController;
use App\Http\Controllers\PerangkatDesa\PenilaianController;
use App\Http\Controllers\Admin\PerhitunganController;
use App\Http\Controllers\HasilController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use App\Models\Rt;
use App\Models\Penduduk;
use App\Models\Kriteria;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Rute yang dibuat oleh laravel/ui, dengan registrasi dinonaktifkan
Auth::routes(['register' => false, 'verify' => true]);

// Ganti /home default dari laravel/ui menjadi /dashboard
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        $viewData = [];

        if ($user->role === 'admin') {
            $totalKriteria = Kriteria::count();
            $penduduks = Penduduk::withCount('penilaians')->get();

            $viewData = [
                'userCount' => User::count(),
                'rtCount' => Rt::count(),
                'pendudukCount' => $penduduks->count(),
                'kriteriaCount' => $totalKriteria,
                'penilaianSelesai' => $penduduks->filter(function ($p) use ($totalKriteria) {
                    return $totalKriteria > 0 && $p->penilaians_count == $totalKriteria;
                })->count(),
                'latestNotifications' => $user->notifications()->take(5)->get(),
            ];
        } else { // Perangkat Desa
            $assignedRtIds = $user->rts()->pluck('rts.id')->toArray();
            $totalKriteria = Kriteria::count();

            $pendudukDiRt = Penduduk::whereIn('rt_id', $assignedRtIds)->withCount('penilaians')->get();

            $viewData = [
                'totalPendudukDiRt' => $pendudukDiRt->count(),
                'penilaianSelesaiDiRt' => $pendudukDiRt->filter(function ($p) use ($totalKriteria) {
                    return $totalKriteria > 0 && $p->penilaians_count == $totalKriteria;
                })->count(),
            ];
        }

        return view('dashboard', $viewData);
    })->name('dashboard');

    // Rute untuk Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Rute untuk Hasil Perankingan (Bisa diakses semua role)
    Route::get('hasil', [HasilController::class, 'index'])->name('hasil.index');

    // Rute Notifikasi
    Route::get('notifications/mark-as-read/{id}', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::get('notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');

    // Rute khusus untuk Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('rts', RtController::class);
        Route::resource('users', UserController::class);
        Route::resource('penduduks', PendudukController::class)->except(['show']);
        Route::resource('kriterias', KriteriaController::class);

        // Rute untuk Impor Penduduk
        Route::get('penduduks/import', [PendudukController::class, 'showImportForm'])->name('penduduks.import.form');
        Route::post('penduduks/import', [PendudukController::class, 'import'])->name('penduduks.import.process');
        Route::get('penduduks/template', [PendudukController::class, 'downloadTemplate'])->name('penduduks.template');

        // Rute untuk Perhitungan
        Route::get('perhitungan', [PerhitunganController::class, 'index'])->name('perhitungan.index');
        Route::post('perhitungan', [PerhitunganController::class, 'calculate'])->name('perhitungan.calculate');

        // Rute untuk Ekspor
        Route::get('hasil/export-excel', [HasilController::class, 'exportExcel'])->name('hasil.exportExcel');
        Route::get('hasil/export-pdf', [HasilController::class, 'exportPdf'])->name('hasil.exportPdf');
    });

    // Rute khusus untuk Perangkat Desa
    Route::middleware('role:perangkat_desa')->prefix('perangkat')->name('perangkat.')->group(function () {
        Route::get('penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
        Route::get('penilaian/{penduduk}/edit', [PenilaianController::class, 'edit'])->name('penilaian.edit');
        Route::put('penilaian/{penduduk}', [PenilaianController::class, 'update'])->name('penilaian.update');
    });
});
