<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\SkalaPenilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SkalaPenilaianController extends Controller
{
    public function edit($id)
    {
        $kriteria = Kriteria::with('skalaPenilaian')
            ->findOrFail($id);

        return view('kriteria.skala', compact('kriteria'));
    }

    public function update(Request $request, $id)
    {
        $kriteria = Kriteria::findOrFail($id);

        $validated = $request->validate([
            'deskripsi' => 'required|array|size:5',
            'deskripsi.*' => 'required|string',
        ]);

        DB::transaction(function () use ($kriteria, $validated) {
            foreach ($validated['deskripsi'] as $nilai => $deskripsi) {
                SkalaPenilaian::updateOrCreate(
                    [
                        'kriteria_id' => $kriteria->id,
                        'nilai' => $nilai,
                    ],
                    [
                        'deskripsi' => $deskripsi,
                    ]
                );
            }
        });

        return redirect('/kriteria')
            ->with('success', 'Rubrik penilaian berhasil diperbarui.');
    }
}
