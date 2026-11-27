@extends('layouts.app')

@section('title', 'Perhitungan MABAC')

@section('content')
<div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 700; color: #1f2937; margin: 0 0 6px;">Perhitungan MABAC</h1>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Transparansi tahapan perhitungan metode MABAC untuk penilaian kinerja karyawan.</p>
    </div>

    @if(!$daftarPeriode->isEmpty())
    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
        <form action="{{ url('/perhitungan') }}" method="GET" style="display: flex; align-items: center; gap: 8px; margin: 0;">
            <label for="periode" style="font-size: 13px; font-weight: 600; color: #374151;">Periode:</label>
            <select name="periode" id="periode" onchange="this.form.submit()" style="padding: 8px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 13px; font-weight: 600; background: #fff; color: #1f2937;">
                @foreach ($daftarPeriode as $itemPeriode)
                    <option value="{{ $itemPeriode }}" {{ $periode == $itemPeriode ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::createFromFormat('Y-m', $itemPeriode)->translatedFormat('F Y') }}
                    </option>
                @endforeach
            </select>
        </form>

        @if(!empty($detailMabac) && !empty($detailMabac['ranking']))
            <a href="{{ url('/perhitungan/cetak?periode=' . $periode) }}" target="_blank"
                style="display: inline-flex; align-items: center; gap: 6px; background-color: #991b1b; color: #ffffff; padding: 9px 16px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; box-shadow: 0 2px 4px rgba(153, 27, 27, 0.2);">
                📄 Export PDF
            </a>
        @endif
    </div>
    @endif
</div>

@if(empty($detailMabac) || empty($detailMabac['ranking']))
    <div style="background: #ffffff; padding: 48px; border-radius: 12px; border: 1px solid #e5e7eb; text-align: center; color: #9ca3af;">
        <div style="font-size: 40px; margin-bottom: 12px;">▥</div>
        <h3 style="font-size: 18px; font-weight: 600; color: #374151; margin: 0 0 8px;">Belum Ada Data Penilaian</h3>
        <p style="margin: 0; font-size: 14px;">Tambahkan penilaian karyawan untuk periode ini terlebih dahulu.</p>
    </div>
@else
    {{-- Tahap 1: Matriks Keputusan X --}}
    <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e5e7eb; margin-bottom: 24px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
        <div style="padding: 18px 24px; border-bottom: 1px solid #e5e7eb; background: #fafafa;">
            <h2 style="font-size: 16px; font-weight: 700; color: #1f2937; margin: 0 0 4px;">1. Matriks Keputusan Awal (X)</h2>
            <p style="font-size: 12px; color: #6b7280; margin: 0;">Nilai evaluasi alternatif karyawan pada masing-masing kriteria (C1 - C5).</p>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <thead style="background: #f9fafb; border-bottom: 1px solid #e5e7eb; color: #4b5563; text-align: center;">
                    <tr>
                        <th style="padding: 12px 20px; text-align: left;">Nama Karyawan</th>
                        @foreach($detailMabac['criteria'] as $c)
                            <th style="padding: 12px 16px; text-transform: uppercase;">{{ $c }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($detailMabac['matrixX'] as $row)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 12px 20px; font-weight: 600; color: #111827;">{{ $row['nama'] }}</td>
                            @foreach($detailMabac['criteria'] as $c)
                                <td style="padding: 12px 16px; text-align: center;">{{ $row[$c] }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr style="background: #fefce8; font-weight: 600;">
                        <td style="padding: 12px 20px; color: #854d0e;">Nilai Min (X-)</td>
                        @foreach($detailMabac['criteria'] as $c)
                            <td style="padding: 12px 16px; text-align: center; color: #854d0e;">{{ $detailMabac['minValues'][$c] }}</td>
                        @endforeach
                    </tr>
                    <tr style="background: #fefce8; font-weight: 600;">
                        <td style="padding: 12px 20px; color: #854d0e;">Nilai Max (X+)</td>
                        @foreach($detailMabac['criteria'] as $c)
                            <td style="padding: 12px 16px; text-align: center; color: #854d0e;">{{ $detailMabac['maxValues'][$c] }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tahap 2: Matriks Normalisasi N --}}
    <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e5e7eb; margin-bottom: 24px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
        <div style="padding: 18px 24px; border-bottom: 1px solid #e5e7eb; background: #fafafa;">
            <h2 style="font-size: 16px; font-weight: 700; color: #1f2937; margin: 0 0 4px;">2. Matriks Normalisasi (N)</h2>
            <p style="font-size: 12px; color: #6b7280; margin: 0;">Rumus Benefit: nij = (xij - x-) / (x+ - x-)</p>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <thead style="background: #f9fafb; border-bottom: 1px solid #e5e7eb; color: #4b5563; text-align: center;">
                    <tr>
                        <th style="padding: 12px 20px; text-align: left;">Nama Karyawan</th>
                        @foreach($detailMabac['criteria'] as $c)
                            <th style="padding: 12px 16px; text-transform: uppercase;">{{ $c }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($detailMabac['matrixN'] as $row)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 12px 20px; font-weight: 600; color: #111827;">{{ $row['nama'] }}</td>
                            @foreach($detailMabac['criteria'] as $c)
                                <td style="padding: 12px 16px; text-align: center;">{{ number_format($row[$c], 4) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tahap 3: Matriks Tertimbang V --}}
    <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e5e7eb; margin-bottom: 24px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
        <div style="padding: 18px 24px; border-bottom: 1px solid #e5e7eb; background: #fafafa;">
            <h2 style="font-size: 16px; font-weight: 700; color: #1f2937; margin: 0 0 4px;">3. Matriks Elemen Tertimbang (V)</h2>
            <p style="font-size: 12px; color: #6b7280; margin: 0;">Rumus: vij = wj * (nij + 1)</p>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <thead style="background: #f9fafb; border-bottom: 1px solid #e5e7eb; color: #4b5563; text-align: center;">
                    <tr>
                        <th style="padding: 12px 20px; text-align: left;">Nama Karyawan</th>
                        @foreach($detailMabac['criteria'] as $c)
                            <th style="padding: 12px 16px; text-transform: uppercase;">{{ $c }} ({{ $detailMabac['weights'][$c] }})</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($detailMabac['matrixV'] as $row)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 12px 20px; font-weight: 600; color: #111827;">{{ $row['nama'] }}</td>
                            @foreach($detailMabac['criteria'] as $c)
                                <td style="padding: 12px 16px; text-align: center;">{{ number_format($row[$c], 4) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tahap 4: Matriks Area Batas Perkiraan G --}}
    <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e5e7eb; margin-bottom: 24px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
        <div style="padding: 18px 24px; border-bottom: 1px solid #e5e7eb; background: #fafafa;">
            <h2 style="font-size: 16px; font-weight: 700; color: #1f2937; margin: 0 0 4px;">4. Matriks Daerah Perkiraan Batas (G)</h2>
            <p style="font-size: 12px; color: #6b7280; margin: 0;">Nilai rata-rata geometrik dari elemen matriks tertimbang (V) untuk setiap kriteria.</p>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <thead style="background: #f9fafb; border-bottom: 1px solid #e5e7eb; color: #4b5563; text-align: center;">
                    <tr>
                        <th style="padding: 12px 20px; text-align: left;">Matriks Batas</th>
                        @foreach($detailMabac['criteria'] as $c)
                            <th style="padding: 12px 16px; text-transform: uppercase;">G ({{ $c }})</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 14px 20px; font-weight: 600; color: #111827;">Nilai G</td>
                        @foreach($detailMabac['criteria'] as $c)
                            <td style="padding: 14px 16px; text-align: center; font-weight: 700; color: #800000;">
                                {{ number_format($detailMabac['matrixG'][$c], 4) }}
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tahap 5: Matriks Jarak Q --}}
    <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e5e7eb; margin-bottom: 24px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
        <div style="padding: 18px 24px; border-bottom: 1px solid #e5e7eb; background: #fafafa;">
            <h2 style="font-size: 16px; font-weight: 700; color: #1f2937; margin: 0 0 4px;">5. Matriks Jarak Alternatif Terhadap Daerah Batas (Q)</h2>
            <p style="font-size: 12px; color: #6b7280; margin: 0;">Rumus: qij = vij - gj</p>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <thead style="background: #f9fafb; border-bottom: 1px solid #e5e7eb; color: #4b5563; text-align: center;">
                    <tr>
                        <th style="padding: 12px 20px; text-align: left;">Nama Karyawan</th>
                        @foreach($detailMabac['criteria'] as $c)
                            <th style="padding: 12px 16px; text-transform: uppercase;">{{ $c }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($detailMabac['matrixQ'] as $row)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 12px 20px; font-weight: 600; color: #111827;">{{ $row['nama'] }}</td>
                            @foreach($detailMabac['criteria'] as $c)
                                <td style="padding: 12px 16px; text-align: center; color: {{ $row[$c] >= 0 ? '#15803d' : '#b91c1c' }};">
                                    {{ number_format($row[$c], 4) }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tahap 6: Nilai Akhir & Ranking S --}}
    <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e5e7eb; margin-bottom: 24px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
        <div style="padding: 18px 24px; border-bottom: 1px solid #e5e7eb; background: #fafafa;">
            <h2 style="font-size: 16px; font-weight: 700; color: #1f2937; margin: 0 0 4px;">6. Hasil Perankingan Akhir (S)</h2>
            <p style="font-size: 12px; color: #6b7280; margin: 0;">Penjumlahan nilai baris matriks jarak (Si = ∑ qij). Nilai tertinggi merupakan karyawan terbaik.</p>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <thead style="background: #f9fafb; border-bottom: 1px solid #e5e7eb; color: #4b5563;">
                    <tr>
                        <th style="padding: 12px 20px; width: 80px; text-align: center;">Peringkat</th>
                        <th style="padding: 12px 20px;">Nama Karyawan</th>
                        <th style="padding: 12px 20px; text-align: center;">Periode</th>
                        <th style="padding: 12px 20px; text-align: center;">Nilai Akhir (S)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($detailMabac['ranking'] as $res)
                        <tr style="border-bottom: 1px solid #f3f4f6; {{ $res['peringkat'] == 1 ? 'background: #fefce8;' : '' }}">
                            <td style="padding: 14px 20px; text-align: center; font-weight: 700;">
                                @if($res['peringkat'] == 1)
                                    <span style="background: #facc15; color: #854d0e; padding: 4px 10px; border-radius: 20px;">🏆 1</span>
                                @else
                                    {{ $res['peringkat'] }}
                                @endif
                            </td>
                            <td style="padding: 14px 20px; font-weight: 600; color: #111827;">{{ $res['nama_karyawan'] }}</td>
                            <td style="padding: 14px 20px; text-align: center; color: #6b7280;">{{ $res['periode'] }}</td>
                            <td style="padding: 14px 20px; text-align: center; font-weight: 700; color: #800000;">
                                {{ number_format($res['nilai_akhir'], 4) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection