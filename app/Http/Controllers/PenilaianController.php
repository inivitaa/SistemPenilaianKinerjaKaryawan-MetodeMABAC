<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use App\Models\Kriteria;
use App\Services\MabacService;

class PenilaianController extends Controller
{
    
    public function index(Request $request, MabacService $mabac)
    {
        $periode = $request->query('periode')
            ?? Penilaian::max('periode');

        $penilaian = Penilaian::with('karyawan')
            ->when($periode, function ($query, $periode) {
                $query->where('periode', $periode);
            })
            ->orderBy('id')
            ->get();

        $hasilMabac = $mabac->calculate($penilaian);

        $daftarPeriode = Penilaian::select('periode')
            ->distinct()
            ->orderByDesc('periode')
            ->pluck('periode');

        return view('penilaian.index', compact(
            'penilaian',
            'periode',
            'hasilMabac',
            'daftarPeriode'
        ));
    }
    
    public function create()
    {
        $karyawan = Karyawan::orderBy('nama_karyawan')->get();

        $kriteria = Kriteria::with('skalaPenilaian')
            ->orderBy('kode')
            ->get();

        return view('penilaian.create', compact(
            'karyawan',
            'kriteria'
        ));
    }


    public function show($id)
    {
        $penilaian = Penilaian::with('karyawan')->findOrFail($id);
        $kriteria = Kriteria::orderBy('kode')->get();

        return view('penilaian.show', compact('penilaian', 'kriteria'));
    }

    public function edit($id)
    {
        $penilaian = Penilaian::with('karyawan')->findOrFail($id);

        $karyawan = Karyawan::orderBy('nama_karyawan')->get();

        $kriteria = \App\Models\Kriteria::with('skalaPenilaian')
            ->orderBy('kode')
            ->get();

        return view('penilaian.edit', compact(
            'penilaian',
            'karyawan',
            'kriteria'
        ));
    }
    
    public function update(Request $request, $id)
    {
        $penilaian = Penilaian::findOrFail($id);

        $validated = $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'periode' => [
                'required',
                'date_format:Y-m',
                'regex:/^\d{4}-(0[1-9]|1[0-2])$/',
            ],
            'c1' => 'required|integer|between:1,5',
            'c2' => 'required|integer|between:1,5',
            'c3' => 'required|integer|between:1,5',
            'c4' => 'required|integer|between:1,5',
            'c5' => 'required|integer|between:1,5',
        ]);

        $penilaian->update($validated);

        return redirect('/penilaian')
            ->with('success', 'Penilaian karyawan berhasil diperbarui.');
    }

    
    public function destroy($id)
    {
        $penilaian = Penilaian::findOrFail($id);
        $penilaian->delete();

        return redirect('/penilaian')
            ->with('success', 'Penilaian karyawan berhasil dihapus.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'periode' => [
                'required',
                'date_format:Y-m',
                'regex:/^\d{4}-(0[1-9]|1[0-2])$/',
            ],
            'c1' => 'required|integer|between:1,5',
            'c2' => 'required|integer|between:1,5',
            'c3' => 'required|integer|between:1,5',
            'c4' => 'required|integer|between:1,5',
            'c5' => 'required|integer|between:1,5',
        ]);

        Penilaian::create($validated);

        return redirect('/penilaian')
            ->with('success', 'Penilaian karyawan berhasil disimpan.');
    }
}
