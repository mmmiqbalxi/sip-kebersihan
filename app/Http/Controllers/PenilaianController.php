<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\DetailPenilaian;
use App\Models\Kelas;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class PenilaianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penilaian = Penilaian::with('kelas','user')
                        ->latest()
                        ->get();

        return view('penilaian.index', compact('penilaian'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelas = Kelas::all();
        $kriteria = Kriteria::where('is_active', true)->get();

        return view('penilaian.create', compact('kelas','kriteria'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'tanggal_penilaian' => 'required|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $kriteria = Kriteria::where('is_active', true)->get();

        $total = 0;

        foreach ($kriteria as $item) {
            $skor = $request->skor[$item->id] ?? 0;
            $total += ($skor * $item->bobot) / 100;
        }

        $path = null;
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('penilaian', 'public');
        }

        $penilaian = Penilaian::create([
            'user_id' => auth()->id(),
            'kelas_id' => $request->kelas_id,
            'tanggal_penilaian' => $request->tanggal_penilaian,
            'total_skor' => $total,
            'catatan' => $request->catatan,
            'foto' => $path,
        ]);

        foreach ($kriteria as $item) {
            DetailPenilaian::create([
                'penilaian_id' => $penilaian->id,
                'kriteria_id' => $item->id,
                'skor' => $request->skor[$item->id] ?? 0,
            ]);
        }

        return redirect()->route('laporan')
            ->with('success','Penilaian berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Penilaian $penilaian)
    {
        $penilaian->load('kelas', 'user', 'detail.kriteria');

        return view('laporan.show', compact('penilaian'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penilaian $penilaian)
    {
        $penilaian->delete();

        return back()->with('success','Data berhasil dihapus');
    }

    public function laporan(Request $request)
    {
        $query = Penilaian::with('kelas','user');

        if ($request->dari && $request->sampai) {
            $query->whereBetween('tanggal_penilaian', [
                $request->dari,
                $request->sampai
            ]);
        }

        if ($request->search) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('kelas', function ($sub) use ($search) {
                    $sub->where('nama_kelas', 'like', "%{$search}%")
                        ->orWhere('wali_kelas', 'like', "%{$search}%");
                })
                ->orWhereHas('user', function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%");
                })
                ->orWhere('total_skor', 'like', "%{$search}%")
                ->orWhere('catatan', 'like', "%{$search}%");
            });
        }

        $data = $query->latest()->paginate(10)->withQueryString();

        return view('laporan.index', compact('data'));
    }

    public function exportPdf(Request $request)
    {
        $query = Penilaian::with('kelas','user');

        if ($request->dari && $request->sampai) {
            $query->whereBetween('tanggal_penilaian', [
                $request->dari,
                $request->sampai
            ]);
        }

        if ($request->search) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('kelas', function ($sub) use ($search) {
                    $sub->where('nama_kelas', 'like', "%{$search}%")
                        ->orWhere('wali_kelas', 'like', "%{$search}%");
                })
                ->orWhereHas('user', function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%");
                })
                ->orWhere('total_skor', 'like', "%{$search}%")
                ->orWhere('catatan', 'like', "%{$search}%");
            });
        }

        $data = $query->latest()->get();

        $periode = null;

        if ($request->dari && $request->sampai) {
            $periode = $request->dari . ' - ' . $request->sampai;
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'laporan.pdf',
            compact('data','periode')
        );

        return $pdf->download('laporan-penilaian.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Penilaian::with('kelas','user');

        if ($request->dari && $request->sampai) {
            $query->whereBetween('tanggal_penilaian', [
                $request->dari,
                $request->sampai
            ]);
        }

        if ($request->search) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('kelas', function ($sub) use ($search) {
                    $sub->where('nama_kelas', 'like', "%{$search}%")
                        ->orWhere('wali_kelas', 'like', "%{$search}%");
                })
                ->orWhereHas('user', function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%");
                })
                ->orWhere('total_skor', 'like', "%{$search}%")
                ->orWhere('catatan', 'like', "%{$search}%");
            });
        }

        $data = $query->latest()->get();

        $periode = null;

        if ($request->dari && $request->sampai) {
            $periode = $request->dari . ' - ' . $request->sampai;
        }

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\LaporanExport($data, $periode),
            'laporan-penilaian.xlsx'
        );
    }

    public function leaderboard(Request $request)
    {
        $mingguList = \App\Models\Penilaian::selectRaw("YEARWEEK(tanggal_penilaian, 1) as yearweek")
            ->groupBy('yearweek')
            ->orderByDesc('yearweek')
            ->limit(8)
            ->pluck('yearweek');

        $selectedYearWeek = $request->minggu ?? $mingguList->first();

        if ($selectedYearWeek) {
            $year = (int) substr($selectedYearWeek, 0, 4);
            $week = (int) substr($selectedYearWeek, 4);
        } else {
            $year = (int) now()->format('Y');
            $week = (int) now()->format('W');
            $selectedYearWeek = $year . $week; 
        }

        $awalMinggu = \Carbon\Carbon::now()->setISODate($year, $week)->startOfWeek();
        $akhirMinggu = \Carbon\Carbon::now()->setISODate($year, $week)->endOfWeek();

        $awalMingguLalu = (clone $awalMinggu)->subWeek();
        $akhirMingguLalu = (clone $akhirMinggu)->subWeek();

        $mingguIni = \App\Models\Penilaian::selectRaw('kelas_id, AVG(total_skor) as rata_rata')
            ->whereBetween('tanggal_penilaian', [$awalMinggu, $akhirMinggu])
            ->groupBy('kelas_id')
            ->get()
            ->keyBy('kelas_id');

        $mingguLalu = \App\Models\Penilaian::selectRaw('kelas_id, AVG(total_skor) as rata_rata')
            ->whereBetween('tanggal_penilaian', [$awalMingguLalu, $akhirMingguLalu])
            ->groupBy('kelas_id')
            ->get()
            ->keyBy('kelas_id');

        $data = $mingguIni->map(function ($item) use ($mingguLalu) {
            $rataLalu = $mingguLalu[$item->kelas_id]->rata_rata ?? 0;
            $item->selisih = round($item->rata_rata - $rataLalu, 2);
            return $item;
        })->sortByDesc('rata_rata')->values();

        $data->load('kelas');

        $mostImproved = $data->sortByDesc('selisih')->first();

        if ($mostImproved && $mostImproved->selisih <= 0) {
            $mostImproved = null;
        }

        return view('leaderboard.index', [
            'data' => $data,
            'awalMinggu' => $awalMinggu,
            'akhirMinggu' => $akhirMinggu,
            'mostImproved' => $mostImproved,
            'mingguList' => $mingguList,
            'selectedYearWeek' => $selectedYearWeek
        ]);
    }

    public function kelasTerbersihPekanIni()
    {
        $awalMinggu = Carbon::now()->startOfWeek();
        $akhirMinggu = Carbon::now()->endOfWeek();

        $data = \App\Models\Penilaian::selectRaw('kelas_id, AVG(total_skor) as rata_rata')
            ->whereBetween('tanggal_penilaian', [$awalMinggu, $akhirMinggu])
            ->groupBy('kelas_id')
            ->with('kelas')
            ->orderByDesc('rata_rata')
            ->first();

        return [
            'data' => $data,
            'awal' => $awalMinggu,
            'akhir' => $akhirMinggu
        ];
    }
}
