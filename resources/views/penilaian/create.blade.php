@extends('layouts.app')

@section('title', 'Tambah Penilaian')

@section('content')
<div class="dashboard-header">
    <div>
        <h1>Tambah Penilaian</h1>
        <p>Isi formulir untuk melakukan penilaian kinerja karyawan.</p>
    </div>
</div>

<div class="activity-section">
    <div class="section-heading">
        <h2>Formulir Penilaian</h2>
        <p>Lengkapi informasi penilaian karyawan.</p>
    </div>

    <form action="{{ url('/penilaian') }}" method="POST">
    @csrf
        {{-- Informasi Penilaian --}}
        <div class="form-group">
            <label for="karyawan">Nama Karyawan</label>
            <select id="karyawan" name="karyawan_id" class="form-control">
                <option value="">-- Pilih Karyawan --</option>

                @foreach ($karyawan as $item)
                    <option value="{{ $item->id }}">
                        {{ $item->nama_karyawan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="periode">Periode Penilaian</label>
            <input
                type="month"
                id="periode"
                name="periode"
                class="form-control"
            >
        </div>

        {{-- Kriteria dan Skala Penilaian dari Database --}}
        @foreach ($kriteria as $item)
            <div class="form-group">
                <label for="{{ strtolower($item->kode) }}">
                    {{ $item->kode }} - {{ $item->nama_kriteria }}
                    (Bobot {{ number_format($item->bobot, 0) }}%)
                </label>

                <select
                    id="{{ strtolower($item->kode) }}"
                    name="{{ strtolower($item->kode) }}"
                    class="form-control"
                    required
                >
                    <option value="">-- Pilih Nilai {{ $item->nama_kriteria }} --</option>

                    @foreach ($item->skalaPenilaian as $skala)
                        <option
                            value="{{ $skala->nilai }}"
                            {{ old(strtolower($item->kode)) == $skala->nilai ? 'selected' : '' }}
                        >
                            {{ $skala->nilai }} - {{ $skala->deskripsi }}
                        </option>
                    @endforeach
                </select>

                @error(strtolower($item->kode))
                    <p style="color: #dc2626;">{{ $message }}</p>
                @enderror
            </div>
        @endforeach


        {{-- Tombol Form --}}
        <div class="form-actions">
            <a href="{{ url('/penilaian') }}" class="btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-add-employee">
                Simpan Penilaian
            </button>
        </div>
    </form>
</div>
@endsection
