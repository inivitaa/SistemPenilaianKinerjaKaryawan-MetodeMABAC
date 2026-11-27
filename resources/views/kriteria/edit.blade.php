
@extends('layouts.app')

@section('title', 'Edit Kriteria')

@section('content')
<div class="dashboard-header">
    <div>
        <h1>Edit Kriteria</h1>
        <p>Perbarui informasi kriteria penilaian kinerja karyawan.</p>
    </div>
</div>

<div class="activity-section">
    <div class="section-heading">
        <h2>Formulir Edit Kriteria</h2>
        <p>Ubah informasi kriteria sesuai kebutuhan.</p>
    </div>

    <form action="{{ url('/kriteria/' . $kriteria->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="kode">Kode Kriteria</label>
            <input
                type="text"
                id="kode"
                name="kode"
                value="{{ old('kode', $kriteria->kode) }}"
                required
            >
            @error('kode')
                <small>{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="nama_kriteria">Nama Kriteria</label>
            <input
                type="text"
                id="nama_kriteria"
                name="nama_kriteria"
                value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}"
                required
            >
            @error('nama_kriteria')
                <small>{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="bobot">Bobot (%)</label>
            <input
                type="number"
                id="bobot"
                name="bobot"
                min="0.01"
                max="100"
                step="0.01"
                value="{{ old('bobot', $kriteria->bobot) }}"
                required
            >
            @error('bobot')
                <small>{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="jenis">Jenis Kriteria</label>
            <select id="jenis" name="jenis" class="form-control" required>
                <option value="benefit" {{ old('jenis', $kriteria->jenis) == 'benefit' ? 'selected' : '' }}>
                    Benefit
                </option>
                <option value="cost" {{ old('jenis', $kriteria->jenis) == 'cost' ? 'selected' : '' }}>
                    Cost
                </option>
            </select>
        </div>

        <div class="form-actions">
            <a href="{{ url('/kriteria') }}" class="btn-cancel">
                Batal
            </a>
            <button type="submit" class="btn-add-employee">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
