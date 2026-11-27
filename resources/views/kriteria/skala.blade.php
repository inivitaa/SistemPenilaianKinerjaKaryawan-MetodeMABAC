
@extends('layouts.app')

@section('title', 'Edit Skala Penilaian')

@section('content')
<div class="dashboard-header">
    <div>
        <h1>Edit Skala Penilaian</h1>
        <p>
            Kriteria: {{ $kriteria->kode }} -
            {{ $kriteria->nama_kriteria }}
        </p>
    </div>
</div>

<div class="activity-section">
    <div class="section-heading">
        <h2>Rubrik Penilaian Nilai 1–5</h2>
        <p>
            Ubah deskripsi sesuai standar operasional yang berlaku.
        </p>
    </div>

    <form action="{{ url('/kriteria/' . $kriteria->id . '/skala') }}"
          method="POST">
        @csrf
        @method('PUT')

        @for ($nilai = 1; $nilai <= 5; $nilai++)
            @php
                $skala = $kriteria->skalaPenilaian
                    ->firstWhere('nilai', $nilai);
            @endphp

            <div class="form-group">
                <label for="deskripsi_{{ $nilai }}">
                    Nilai {{ $nilai }}
                </label>

                <textarea
                    id="deskripsi_{{ $nilai }}"
                    name="deskripsi[{{ $nilai }}]"
                    rows="4"
                    required
                >{{ old('deskripsi.' . $nilai, $skala?->deskripsi ?? '') }}</textarea>

                @error('deskripsi.' . $nilai)
                    <p style="color: #dc2626;">{{ $message }}</p>
                @enderror
            </div>
        @endfor

        <div class="form-actions">
            <a href="{{ url('/kriteria') }}" class="btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-add-employee">
                Simpan Rubrik
            </button>
        </div>
    </form>
</div>
@endsection
