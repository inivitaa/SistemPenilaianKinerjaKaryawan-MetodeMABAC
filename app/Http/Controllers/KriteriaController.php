<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::orderBy('kode')->get();

        return view('kriteria.index', compact('kriteria'));
    }

    public function create()
    {
        return view('kriteria.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:10|unique:kriteria,kode',
            'nama_kriteria' => 'required|string|max:255',
            'bobot' => 'required|numeric|gt:0|lte:100',
            'jenis' => 'required|in:benefit,cost',
        ]);

        Kriteria::create($validated);

        return redirect('/kriteria')
            ->with('success', 'Kriteria berhasil ditambahkan.');
    }
    
    public function edit($id)
    {
        $kriteria = Kriteria::findOrFail($id);

        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, $id)
    {
        $kriteria = Kriteria::findOrFail($id);

        $validated = $request->validate([
            'kode' => 'required|string|max:10|unique:kriteria,kode,' . $id,
            'nama_kriteria' => 'required|string|max:255',
            'bobot' => 'required|numeric|gt:0|lte:100',
            'jenis' => 'required|in:benefit,cost',
        ]);

        $kriteria->update($validated);

        return redirect('/kriteria')
            ->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kriteria = Kriteria::findOrFail($id);

        $kriteria->delete();

        return redirect('/kriteria')
            ->with('success', 'Kriteria berhasil dihapus.');
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'kriteria'                 => 'required|array|min:1',
            'kriteria.*.nama_kriteria' => 'required|string|max:255',
            'kriteria.*.bobot'         => 'required|numeric|gt:0|lte:100',
            'kriteria.*.jenis'         => 'required|in:benefit,cost',
        ]);

        // Hitung total bobot keseluruhan
        $totalBobot = 0;
        foreach ($request->kriteria as $item) {
            $totalBobot += (float) $item['bobot'];
        }

        // Validasi mutlak: total bobot wajib tepat 100%
        if (round($totalBobot, 2) !== 100.0) {
            return redirect('/kriteria')
                ->withInput()
                ->withErrors([
                    'bobot' => 'Total bobot seluruh kriteria harus tepat 100% (total saat ini: ' . $totalBobot . '%).'
                ]);
        }

        // Simpan seluruh perubahan kriteria sekaligus
        foreach ($request->kriteria as $id => $data) {
            Kriteria::where('id', $id)->update([
                'nama_kriteria' => $data['nama_kriteria'],
                'bobot'         => $data['bobot'],
                'jenis'         => $data['jenis'],
            ]);
        }

        return redirect('/kriteria')
            ->with('success', 'Seluruh kriteria dan bobot (Total 100%) berhasil disimpan.');
    }

}
