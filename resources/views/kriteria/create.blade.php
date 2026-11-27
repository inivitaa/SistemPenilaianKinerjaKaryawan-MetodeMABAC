@extends('layouts.app')

@section('title', 'Tambah Kriteria')

@section('content')
<div class="dashboard-header">
    <div>
        <h1>Tambah Kriteria</h1>
        <p>Tambahkan kriteria penilaian kinerja karyawan.</p>
    </div>
</div>

<div class="activity-section">
    <div class="section-heading">
        <h2>Formulir Kriteria</h2>
        <p>Lengkapi informasi kriteria yang akan digunakan.</p>
    </div>

    @if ($errors->any())
        <div style="margin-top: 16px; padding: 12px 16px; background: #fef2f2; border-left: 4px solid #dc2626; color: #991b1b; border-radius: 8px; font-size: 13.5px;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/kriteria') }}" method="POST" class="employee-form">
        @csrf

        <div class="form-group">
            <label for="kode">Kode Kriteria</label>
            <input
                type="text"
                id="kode"
                name="kode"
                value="{{ old('kode') }}"
                placeholder="Contoh: C6"
                required
            >
        </div>

        <div class="form-group">
            <label for="nama_kriteria">Nama Kriteria</label>
            <input
                type="text"
                id="nama_kriteria"
                name="nama_kriteria"
                value="{{ old('nama_kriteria') }}"
                placeholder="Contoh: Disiplin"
                required
            >
        </div>

        <div class="form-group">
            <label for="bobot">Bobot (%)</label>
            <input
                type="number"
                id="bobot"
                name="bobot"
                value="{{ old('bobot') }}"
                min="1"
                max="100"
                step="any"
                placeholder="Contoh: 25"
                required
            >
        </div>

        <div class="form-group">
            <label for="jenis">Jenis Kriteria</label>
            <select id="jenis" name="jenis" class="form-control" required>
                <option value="benefit" {{ old('jenis') == 'benefit' ? 'selected' : '' }}>Benefit</option>
                <option value="cost" {{ old('jenis') == 'cost' ? 'selected' : '' }}>Cost</option>
            </select>
        </div>

        <div class="form-buttons">
            <a href="{{ url('/kriteria') }}" class="btn-cancel">
                Batal
            </a>
            <button type="submit" class="btn-save">
                Simpan Kriteria
            </button>
        </div>
    </form>
</div>
@endsection