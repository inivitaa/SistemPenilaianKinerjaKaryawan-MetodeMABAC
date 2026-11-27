
@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')
<div class="dashboard-header">
    <div>
        <h1>Edit Data Karyawan</h1>
        <p>Perbarui informasi karyawan di bawah ini.</p>
    </div>
</div>

<div class="activity-section">
    <div class="section-heading">
        <h2>Form Edit Karyawan</h2>
        <p>Silakan ubah data yang ingin diperbarui.</p>
    </div>

    @if ($errors->any())
        <div class="success-message" style="background: #fff1f0; color: #b42318;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/karyawan/' . $karyawan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama_karyawan">Nama Karyawan</label>
            <input
                type="text"
                id="nama_karyawan"
                name="nama_karyawan"
                class="form-control"
                value="{{ old('nama_karyawan', $karyawan->nama_karyawan) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea
                id="alamat"
                name="alamat"
                class="form-control"
                required
            >{{ old('alamat', $karyawan->alamat) }}</textarea>
        </div>

        <div class="form-group">
            <label for="nomor_hp">Nomor HP</label>
            <input
                type="text"
                id="nomor_hp"
                name="nomor_hp"
                class="form-control"
                value="{{ old('nomor_hp', $karyawan->nomor_hp) }}"
                required
            >
        </div>

        {{-- <button type="submit" class="btn-add-employee">
            Simpan Perubahan
        </button>

        <div class="form-buttons">
        <a href="{{ url('/karyawan') }}" class="btn-cancel">
            Batal
        </a>
        </div> --}}
        <div class="form-buttons">
                <a href="{{ url('/karyawan') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-add-employee">
                    Simpan Perubahan
                </button>
            </div>
    </form>
</div>
@endsection
