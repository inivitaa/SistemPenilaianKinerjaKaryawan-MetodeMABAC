@extends('layouts.app')

@section('title', 'Detail Penilaian')

@section('content')
<div class="dashboard-header">
    <div>
        <h1>Detail Penilaian</h1>
        <p>Informasi lengkap penilaian kinerja karyawan.</p>
    </div>
</div>

<div class="activity-section">
    <div class="employee-header">
        <div class="section-heading">
            <h2>Informasi Penilaian</h2>
            <p>Detail data penilaian karyawan.</p>
        </div>
    </div>

    <div style="padding: 20px;">
        <table class="employee-table detail-table">
            <tbody>
                <tr>
                    <th>Nama Karyawan</th>
                    <td>{{ $penilaian->karyawan->nama_karyawan }}</td>
                </tr>
                <tr>
                    <th>Periode Penilaian</th>
                    <td>{{ $penilaian->periode }}</td>
                </tr>
                @foreach ($kriteria as $item)
                    @php
                        $kode = strtolower($item->kode);
                    @endphp
                    <tr>
                        <th>{{ $item->kode }} - {{ $item->nama_kriteria }} ({{ number_format($item->bobot, 0) }}%)</th>
                        <td>{{ $penilaian->$kode ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            <a href="{{ url('/penilaian') }}" class="btn-add-employee">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection