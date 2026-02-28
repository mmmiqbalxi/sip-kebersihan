<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kriteria = Kriteria::latest()->get();
        return view('kriteria.index', compact('kriteria'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kriteria.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required',
            'bobot' => 'required|numeric|min:1|max:100',
        ]);

        $totalBobot = Kriteria::where('is_active', true)->sum('bobot');

        $bobotBaru = $request->bobot;

        if ($request->has('is_active')) {
            $totalBaru = $totalBobot + $bobotBaru;
        } else {
            $totalBaru = $totalBobot;
        }

        if ($totalBaru > 100) {
            return back()
                ->withErrors(['bobot' => 'Total bobot kriteria aktif tidak boleh lebih dari 100%'])
                ->withInput();
        }

        Kriteria::create([
            'nama_kriteria' => $request->nama_kriteria,
            'bobot' => $request->bobot,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('kriteria.index')
            ->with('success', 'Data kriteria berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.edit', compact('kriteria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kriteria $kriteria)
    {
        $request->validate([
            'nama_kriteria' => 'required',
            'bobot' => 'required|numeric|min:1|max:100',
        ]);

        $totalBobot = Kriteria::where('is_active', true)
            ->where('id', '!=', $kriteria->id)
            ->sum('bobot');

        $bobotBaru = $request->bobot;

        if ($request->has('is_active')) {
            $totalBaru = $totalBobot + $bobotBaru;
        } else {
            $totalBaru = $totalBobot;
        }

        if ($totalBaru > 100) {
            return back()
                ->withErrors(['bobot' => 'Total bobot kriteria aktif tidak boleh lebih dari 100%'])
                ->withInput();
        }

        $kriteria->update([
            'nama_kriteria' => $request->nama_kriteria,
            'bobot' => $request->bobot,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('kriteria.index')
            ->with('success', 'Data kriteria berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();

        return redirect()->route('kriteria.index')
            ->with('success', 'Data kriteria berhasil dihapus');
    }
}
