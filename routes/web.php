
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\SkalaPenilaianController;

// Autentikasi (Login & Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Seluruh halaman sistem wajib login terlebih dahulu
Route::middleware('auth')->group(function () {

Route::get('/', function (\App\Services\MabacService $mabac) {
    $totalKaryawan  = \App\Models\Karyawan::count();
    $totalPenilaian = \App\Models\Penilaian::count();
    $totalKriteria  = \App\Models\Kriteria::count();

    $periodeTerbaru = \App\Models\Penilaian::max('periode');
    $rankingTerbaru = [];

    if ($periodeTerbaru) {
        $penilaian = \App\Models\Penilaian::with('karyawan')
            ->where('periode', $periodeTerbaru)
            ->orderBy('id')
            ->get();

        $detailMabac = $mabac->calculateDetail($penilaian);
        $rankingTerbaru = array_slice($detailMabac['ranking'] ?? [], 0, 5);
    }

    return view('dashboard.index', compact(
        'totalKaryawan',
        'totalPenilaian',
        'totalKriteria',
        'periodeTerbaru',
        'rankingTerbaru'
    ));
})->name('dashboard');

// Profil Pengguna
    Route::get('/profil', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profil', [AuthController::class, 'updateProfile'])->name('profile.update');
    
// Data Karyawan
Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
Route::get('/karyawan/create', [KaryawanController::class, 'create'])->name('karyawan.create');
Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');

Route::get('/karyawan/{id}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
Route::put('/karyawan/{id}', [KaryawanController::class, 'update'])->name('karyawan.update');
Route::delete('/karyawan/{id}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');

/// Penilaian Karyawan
Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
Route::get('/penilaian/create', [PenilaianController::class, 'create'])->name('penilaian.create');
Route::post('/penilaian', [PenilaianController::class, 'store'])->name('penilaian.store');

Route::get('/penilaian/{id}', [PenilaianController::class, 'show'])->name('penilaian.show');
Route::get('/penilaian/{id}/edit', [PenilaianController::class, 'edit'])->name('penilaian.edit');
Route::put('/penilaian/{id}', [PenilaianController::class, 'update'])->name('penilaian.update');
Route::delete('/penilaian/{id}', [PenilaianController::class, 'destroy'])->name('penilaian.destroy');

// Kriteria & Bobot
Route::get('/kriteria', [KriteriaController::class, 'index'])->name('kriteria.index');
Route::get('/kriteria/create', [KriteriaController::class, 'create'])->name('kriteria.create');
Route::post('/kriteria', [KriteriaController::class, 'store'])->name('kriteria.store');

Route::put('/kriteria/bulk-update', [\App\Http\Controllers\KriteriaController::class, 'bulkUpdate'])->name('kriteria.bulkUpdate');

Route::get('/kriteria/{id}/edit', [KriteriaController::class, 'edit'])->name('kriteria.edit');
Route::put('/kriteria/{id}', [KriteriaController::class, 'update'])->name('kriteria.update');
Route::delete('/kriteria/{id}', [KriteriaController::class, 'destroy'])->name('kriteria.destroy');


Route::get('/kriteria/{id}/skala', [SkalaPenilaianController::class, 'edit'])->name('skala.edit');
Route::put('/kriteria/{id}/skala', [SkalaPenilaianController::class, 'update'])->name('skala.update');


// Perhitungan MABAC
Route::get('/perhitungan', function (\Illuminate\Http\Request $request, \App\Services\MabacService $mabac) {
    $periode = $request->query('periode') ?? \App\Models\Penilaian::max('periode');

    $penilaian = \App\Models\Penilaian::with('karyawan')
        ->when($periode, function ($query, $periode) {
            $query->where('periode', $periode);
        })
        ->orderBy('id')
        ->get();

    $detailMabac = $mabac->calculateDetail($penilaian);

    $daftarPeriode = \App\Models\Penilaian::select('periode')
        ->distinct()
        ->orderByDesc('periode')
        ->pluck('periode');

    return view('perhitungan.index', compact('detailMabac', 'periode', 'daftarPeriode'));
})->name('mabac.index');

// Export PDF Langsung Download Laporan MABAC
Route::get('/perhitungan/cetak', function (\Illuminate\Http\Request $request, \App\Services\MabacService $mabac) {
    $periode = $request->query('periode') ?? \App\Models\Penilaian::max('periode');

    $penilaian = \App\Models\Penilaian::with('karyawan')
        ->when($periode, function ($query, $periode) {
            $query->where('periode', $periode);
        })
        ->orderBy('id')
        ->get();

    $detailMabac = $mabac->calculateDetail($penilaian);
    $kriteria = \App\Models\Kriteria::orderBy('kode')->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('perhitungan.cetak', compact('detailMabac', 'periode', 'kriteria'))
        ->setPaper('a4', 'portrait');

    $namaFile = 'Laporan-Kinerja-MABAC-' . ($periode ?? 'Semua') . '.pdf';

    return $pdf->download($namaFile);
})->name('mabac.cetak');

});