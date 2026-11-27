
@extends('layouts.app')

@section('title', 'Penilaian Karyawan')

@section('content')
<div class="dashboard-header">
    <div>
        <h1>Penilaian Karyawan</h1>
        <p>Kelola penilaian kinerja karyawan sesuai kriteria yang digunakan.</p>
    </div>
</div>

@if ($errors->any())
    <div class="success-message" style="background: #fff1f0; color: #b42318;">
        <strong>Penilaian gagal disimpan:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="activity-section">

    <div class="employee-header">
        <div class="section-heading">
            <h2>Daftar Penilaian</h2>
            <p>Daftar penilaian kinerja karyawan.</p>
        </div>
    
        <form action="{{ url('/penilaian') }}" method="GET"
            style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 20px;">
            <label for="periode" style="font-weight: 600;">
                Periode Penilaian:
            </label>

            <select
                name="periode"
                id="periode"
                class="form-control"
                style="max-width: 220px;"
                onchange="this.form.submit()"
            >
                @foreach ($daftarPeriode as $itemPeriode)
                    <option
                        value="{{ $itemPeriode }}"
                        {{ $periode == $itemPeriode ? 'selected' : '' }}
                    >
                        {{ \Carbon\Carbon::createFromFormat('Y-m', $itemPeriode)->translatedFormat('F Y') }}
                    </option>
                @endforeach
            </select>
        </form>


        <div class="employee-actions">
            <a href="{{ url('/penilaian/create') }}" class="btn-add-employee">
                + Tambah Penilaian
            </a>
        </div>
    </div>

    <div class="employee-table-wrapper">
        <table class="employee-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Karyawan</th>
                    <th>Periode Penilaian</th>
                    <th>Nilai Akhir</th>
                    <th>Peringkat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            
            <tbody>
                @forelse ($hasilMabac as $index => $hasil)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $hasil['nama_karyawan'] }}</td>
                        <td>{{ $hasil['periode'] }}</td>
                        <td>{{ number_format($hasil['nilai_akhir'], 4) }}</td>
                        <td>{{ $hasil['peringkat'] }}</td>                  
                        <td>
                            <a href="{{ url('/penilaian/' . $hasil['penilaian_id']) }}"
                            class="btn-add-employee">
                                Detail
                            </a>

                            <a href="{{ url('/penilaian/' . $hasil['penilaian_id'] . '/edit') }}"
                            class="btn-edit">
                                Edit
                            </a>
            
                            <form action="{{ url('/penilaian/' . $hasil['penilaian_id']) }}"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Yakin ingin menghapus penilaian ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Hapus
                                </button>
                            </form>

                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-table">
                            Belum ada data penilaian untuk periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>
@endsection
