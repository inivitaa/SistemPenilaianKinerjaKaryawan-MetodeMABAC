@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')
    <div class="dashboard-header">
        <div>
            <h1>Tambah Karyawan</h1>
            <p>Masukkan informasi karyawan yang akan didaftarkan.</p>
        </div>
    </div>

    <div class="activity-section">
        <div class="section-heading">
            <h2>Formulir Data Karyawan</h2>
            <p>Lengkapi informasi berikut dengan benar.</p>
        </div>

        <form
            class="employee-form"
            action="{{ url('/karyawan') }}"
            method="POST"
        >
            @csrf

            <div class="form-group">
                <label for="nama_karyawan">Nama Karyawan</label>
                <input
                    type="text"
                    id="nama_karyawan"
                    name="nama_karyawan"
                    value="{{ old('nama_karyawan') }}"
                    placeholder="Masukkan nama karyawan"
                    required
                >
                @error('nama_karyawan')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea
                    id="alamat"
                    name="alamat"
                    rows="3"
                    placeholder="Masukkan alamat karyawan"
                    required
                >{{ old('alamat') }}</textarea>
                @error('alamat')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="nomor_hp">Nomor HP</label>
                <input
                    type="tel"
                    id="nomor_hp"
                    name="nomor_hp"
                    value="{{ old('nomor_hp') }}"
                    placeholder="Masukkan nomor HP"
                    maxlength="20"
                    required
                >
                @error('nomor_hp')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-buttons">
                <a href="{{ url('/karyawan') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-save">
                    Simpan Karyawan
                </button>
            </div>
        </form>
    </div>
@endsection
