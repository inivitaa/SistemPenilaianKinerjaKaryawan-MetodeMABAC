
@extends('layouts.app')

@section('title', 'Edit Penilaian')

@section('content')
<div class="dashboard-header">
    <div>
        <h1>Edit Penilaian</h1>
        <p>Ubah data penilaian kinerja karyawan.</p>
    </div>
</div>

<div class="activity-section">
    <div class="employee-header">
        <div class="section-heading">
            <h2>Form Edit Penilaian</h2>
            <p>Perbarui informasi dan nilai kriteria karyawan.</p>
        </div>
    </div>

    <div style="padding: 20px;">
        @if ($errors->any())
            <div class="success-message" style="background: #fff1f0; color: #b42318;">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/penilaian/' . $penilaian->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="karyawan_id">Nama Karyawan</label>
                <select id="karyawan_id" name="karyawan_id" class="form-control" required>
                    <option value="">-- Pilih Karyawan --</option>
                    @foreach ($karyawan as $item)
                        <option value="{{ $item->id }}"
                            {{ old('karyawan_id', $penilaian->karyawan_id) == $item->id ? 'selected' : '' }}>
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
                    value="{{ old('periode', $penilaian->periode) }}"
                    required
                >
            </div>
    
            {{-- Kriteria dan Skala Penilaian dari Database --}}
            @foreach ($kriteria as $item)
                @php
                    $kode = strtolower($item->kode);
                @endphp

                <div class="form-group">
                    <label for="{{ $kode }}">
                        {{ $item->kode }} - {{ $item->nama_kriteria }}
                        (Bobot {{ number_format($item->bobot, 0) }}%)
                    </label>

                    <select
                        id="{{ $kode }}"
                        name="{{ $kode }}"
                        class="form-control"
                        required
                    >
                        <option value="">
                            -- Pilih Nilai {{ $item->nama_kriteria }} --
                        </option>

                        @foreach ($item->skalaPenilaian as $skala)
                            <option
                                value="{{ $skala->nilai }}"
                                {{ old($kode, $penilaian->$kode) == $skala->nilai ? 'selected' : '' }}
                            >
                                {{ $skala->nilai }} - {{ $skala->deskripsi }}
                            </option>
                        @endforeach
                    </select>

                    @error($kode)
                        <p style="color: #dc2626;">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <div style="margin-top: 20px;">
                <button type="submit" class="btn-add-employee">
                    Simpan Perubahan
                </button>
                <a href="{{ url('/penilaian') }}" class="btn-cancel">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
