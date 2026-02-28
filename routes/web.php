<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PenilaianController;
use Carbon\Carbon;
use App\Models\Kelas;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;

Route::get('/', function () {

    $awalMinggu = Carbon::now()->startOfWeek();
    $akhirMinggu = Carbon::now()->endOfWeek();

    $query = Penilaian::selectRaw('kelas_id, AVG(total_skor) as rata_rata, COUNT(id) as jumlah_penilaian')
        ->whereBetween('tanggal_penilaian', [$awalMinggu, $akhirMinggu])
        ->groupBy('kelas_id')
        ->with('kelas')
        ->orderByDesc('rata_rata');

    $topKelas = (clone $query)->limit(3)->get();

    $ranking = $query->paginate(10)->withQueryString();

    return view('landing', compact('topKelas','ranking','awalMinggu','akhirMinggu'));
});

Route::middleware('auth')->group(function () {
    // dashboard semua role
    Route::get('/dashboard', function (Request $request) {

        $controller = app(\App\Http\Controllers\PenilaianController::class);
        $hasil = $controller->kelasTerbersihPekanIni();

        $awalMinggu = Carbon::now()->startOfWeek();
        $akhirMinggu = Carbon::now()->endOfWeek();

        $totalKelas = Kelas::count();
        $totalKriteria = Kriteria::where('is_active', true)->count();

        $penilaianMingguIni = Penilaian::whereBetween('tanggal_penilaian', [$awalMinggu, $akhirMinggu])->count();

        $rataSekolah = Penilaian::whereBetween('tanggal_penilaian', [$awalMinggu, $akhirMinggu])
            ->avg('total_skor');

        $kelasList = Kelas::orderBy('nama_kelas')->get();

        $selectedKelas = $request->kelas_id ?? ($kelasList->first()->id ?? null);

        $grafikData = [];
        $grafikLabel = [];

        if ($selectedKelas) {

            $mingguTerakhir = $request->minggu ?? 5;

            for ($i = $mingguTerakhir - 1; $i >= 0; $i--) {

                $start = Carbon::now()->subWeeks($i)->startOfWeek();
                $end = Carbon::now()->subWeeks($i)->endOfWeek();

                $rata = Penilaian::where('kelas_id', $selectedKelas)
                    ->whereBetween('tanggal_penilaian', [$start, $end])
                    ->avg('total_skor');

                $grafikLabel[] = 'Minggu ' . $start->format('d M');
                $grafikData[] = $rata ? round($rata,2) : 0;
            }
        }

        return view('dashboard', [
            'kelasTerbaik' => $hasil['data'],
            'awalMinggu' => $hasil['awal'],
            'akhirMinggu' => $hasil['akhir'],
            'totalKelas' => $totalKelas,
            'totalKriteria' => $totalKriteria,
            'penilaianMingguIni' => $penilaianMingguIni,
            'rataSekolah' => $rataSekolah,
            'kelasList' => $kelasList,
            'selectedKelas' => $selectedKelas,
            'selectedMinggu' => $mingguTerakhir,
            'grafikLabel' => $grafikLabel,
            'grafikData' => $grafikData
        ]);

    })->name('dashboard');

    // admin
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('kelas', KelasController::class)->parameters([
            'kelas' => 'kelas'
        ]);

        Route::resource('kriteria', KriteriaController::class)->parameters([
            'kriteria' => 'kriteria'
        ]);
    });

    // admin dan penilai
    Route::middleware(['role:admin,penilai'])->group(function () {
        Route::resource('penilaian', PenilaianController::class)
            ->only(['create','store']);

        Route::get('/laporan', [PenilaianController::class, 'laporan'])->name('laporan');
        Route::get('/laporan/export-pdf', [PenilaianController::class, 'exportPdf'])->name('laporan.pdf');
        Route::get('/laporan/export-excel', [PenilaianController::class, 'exportExcel'])->name('laporan.excel');
        Route::delete('/laporan/{penilaian}', [PenilaianController::class, 'destroy'])->name('laporan.destroy');
        Route::get('/laporan/{penilaian}', [PenilaianController::class, 'show'])
            ->name('laporan.show');
    });

    // admin dan guru
    Route::middleware(['role:admin,guru'])->group(function () {
        Route::get('/leaderboard', [PenilaianController::class, 'leaderboard'])
            ->name('leaderboard');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
