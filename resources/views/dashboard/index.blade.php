@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-header">
        <div>
            <h1>Dashboard</h1>
            <p>Selamat datang di Sistem Pendukung Keputusan Penilaian Kinerja Karyawan.</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon employee-icon">♙</div>
            <div>
                <p>Total Karyawan</p>
                <h2>{{ $totalKaryawan }}</h2>
                <span>Data karyawan terdaftar</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon assessment-icon">▤</div>
            <div>
                <p>Penilaian Karyawan</p>
                <h2>{{ $totalPenilaian }}</h2>
                <span>Penilaian tercatat</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon criteria-icon">☷</div>
            <div>
                <p>Kriteria Penilaian</p>
                <h2>{{ $totalKriteria }}</h2>
                <span>Kriteria yang digunakan</span>
            </div>
        </div>
    </div>

    <div class="activity-section">
        <div class="employee-header">
            <div class="section-heading">
                <h2>Ringkasan Hasil Penilaian MABAC {{ $periodeTerbaru ? '(' . $periodeTerbaru . ')' : '' }}</h2>
                <p>Peringkat kinerja karyawan terbaik berdasarkan perhitungan metode MABAC periode terbaru.</p>
            </div>

            @if (!empty($rankingTerbaru))
                <div class="employee-actions">
                    <a href="{{ url('/perhitungan?periode=' . $periodeTerbaru) }}" class="btn-add-employee">
                        Lihat Perhitungan Lengkap
                    </a>
                </div>
            @endif
        </div>

        @if (empty($rankingTerbaru))
            <div class="empty-activity">
                <div class="empty-icon">▤</div>
                <h3>Belum Ada Aktivitas</h3>
                <p>Ringkasan peringkat kinerja karyawan akan otomatis ditampilkan di sini setelah data penilaian diinput.</p>
            </div>
        @else
            <div class="employee-table-wrapper">
                <table class="employee-table">
                    <thead>
                        <tr>
                            <th style="width: 110px;">Peringkat</th>
                            <th>Nama Karyawan</th>
                            <th>Nilai Akhir (Si)</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rankingTerbaru as $row)
                            @php
                                $nilai = $row['skor'] ?? $row['nilai_akhir'] ?? 0;
                            @endphp
                            <tr>
                                <td>
                                    @if ($row['peringkat'] == 1)
                                        <span style="display: inline-block; padding: 4px 10px; border-radius: 6px; background: #fef3c7; color: #92400e; font-weight: 700;">
                                            #1 Terbaik
                                        </span>
                                    @else
                                        <strong>#{{ $row['peringkat'] }}</strong>
                                    @endif
                                </td>
                                <td style="font-weight: 600; color: #1f2937;">
                                    {{ $row['nama_karyawan'] ?? ($row['karyawan']->nama_karyawan ?? '-') }}
                                </td>
                                <td style="font-weight: 700; color: #991b1b;">
                                    {{ number_format($nilai, 4) }}
                                </td>
                                <td>
                                    @if ($nilai > 0)
                                        <span style="color: #166534; font-weight: 600;">Di Atas Area Perkiraan Batas</span>
                                    @elseif ($nilai == 0)
                                        <span style="color: #92400e; font-weight: 600;">Tepat di Area Perkiraan Batas</span>
                                    @else
                                        <span style="color: #991b1b; font-weight: 600;">Di Bawah Area Perkiraan Batas</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection