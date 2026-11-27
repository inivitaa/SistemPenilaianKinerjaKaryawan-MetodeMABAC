<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Penilaian Kinerja Karyawan — Metode MABAC</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.5cm 1.8cm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #111827;
            margin: 0;
            padding: 0;
            font-size: 11.5pt;
            line-height: 1.45;
        }
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000000;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        .kop-surat h1 {
            margin: 0;
            font-size: 17pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .kop-surat h2 {
            margin: 4px 0 0;
            font-size: 12.5pt;
            font-weight: normal;
        }
        .kop-surat p {
            margin: 3px 0 0;
            font-size: 10pt;
            color: #374151;
        }
        .info-laporan {
            margin-bottom: 16px;
            font-size: 11pt;
        }
        .info-laporan table {
            border-collapse: collapse;
        }
        .info-laporan td {
            padding: 2px 8px 2px 0;
        }
        h3.judul-tabel {
            font-size: 11.5pt;
            margin: 18px 0 8px;
            border-left: 4px solid #800000;
            padding-left: 8px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 10.5pt;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #374151;
            padding: 6px 10px;
            text-align: center;
        }
        table.data-table th {
            background-color: #f3f4f6;
            font-weight: bold;
        }
        table.data-table td.text-left {
            text-align: left;
        }
        .highlight-rank1 {
            background-color: #fef9c3;
            font-weight: bold;
        }
        table.ttd-table {
            width: 100%;
            margin-top: 32px;
            border-collapse: collapse;
        }
        table.ttd-table td.ttd-kiri {
            width: 60%;
        }
        table.ttd-table td.ttd-kanan {
            width: 40%;
            text-align: center;
            font-size: 11pt;
        }
        .ttd-space {
            height: 60px;
        }
    </style>
</head>
<body>

    {{-- Kop Laporan --}}
    <div class="kop-surat">
        <h1>Dapoer Cageur</h1>
        <h2>Laporan Hasil Penilaian Kinerja Karyawan (Metode MABAC)</h2>
        <p>Semarang, Jawa Tengah</p>
    </div>

    {{-- Informasi Periode & Tanggal Cetak --}}
    <div class="info-laporan">
        <table>
            <tr>
                <td><strong>Periode Penilaian</strong></td>
                <td>:</td>
                <td>{{ $periode ? \Carbon\Carbon::createFromFormat('Y-m', $periode)->translatedFormat('F Y') : '-' }}</td>
            </tr>
            <tr>
                <td><strong>Metode Keputusan</strong></td>
                <td>:</td>
                <td>Multi-Attributive Border Approximation Area Comparison (MABAC)</td>
            </tr>
            <tr>
                <td><strong>Tanggal Cetak</strong></td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
            </tr>
        </table>
    </div>

    @if(empty($detailMabac) || empty($detailMabac['ranking']))
        <p style="text-align: center; padding: 30px; border: 1px dashed #9ca3af;">
            Belum ada data penilaian pada periode ini.
        </p>
    @else
        {{-- Tabel 1: Kriteria & Bobot --}}
        <h3 class="judul-tabel">A. Daftar Kriteria dan Bobot Penilaian</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Kode</th>
                    <th>Nama Kriteria</th>
                    <th>Jenis</th>
                    <th style="width: 100px;">Bobot</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kriteria as $k)
                    <tr>
                        <td>{{ $k->kode }}</td>
                        <td class="text-left">{{ $k->nama_kriteria }}</td>
                        <td style="text-transform: capitalize;">{{ $k->jenis }}</td>
                        <td>{{ number_format($k->bobot, 0) }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Tabel 2: Matriks Keputusan Awal --}}
        <h3 class="judul-tabel">B. Matriks Keputusan Awal (X)</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 45px;">No</th>
                    <th>Nama Karyawan</th>
                    @foreach($detailMabac['criteria'] as $c)
                        <th style="text-transform: uppercase;">{{ $c }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($detailMabac['matrixX'] as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-left">{{ $row['nama'] }}</td>
                        @foreach($detailMabac['criteria'] as $c)
                            <td>{{ $row[$c] }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Tabel 3: Hasil Akhir & Peringkat --}}
        <h3 class="judul-tabel">C. Hasil Akhir Perhitungan dan Perankingan Kinerja</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 80px;">Peringkat</th>
                    <th>Nama Karyawan</th>
                    <th>Periode</th>
                    <th style="width: 140px;">Nilai Akhir (S)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($detailMabac['ranking'] as $res)
                    <tr class="{{ $res['peringkat'] == 1 ? 'highlight-rank1' : '' }}">
                        <td>{{ $res['peringkat'] }}</td>
                        <td class="text-left">{{ $res['nama_karyawan'] }}</td>
                        <td>{{ $res['periode'] }}</td>
                        <td>{{ number_format($res['nilai_akhir'], 4) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @php
            $terbaik = $detailMabac['ranking'][0];
        @endphp
        <p style="font-size: 11pt; margin-top: 10px;">
            Berdasarkan hasil perhitungan menggunakan metode MABAC pada periode
            <strong>{{ \Carbon\Carbon::createFromFormat('Y-m', $periode)->translatedFormat('F Y') }}</strong>,
            karyawan dengan kinerja terbaik adalah <strong>{{ $terbaik['nama_karyawan'] }}</strong>
            dengan nilai akhir sebesar <strong>{{ number_format($terbaik['nilai_akhir'], 4) }}</strong>.
        </p>

        {{-- Tanda Tangan --}}
        <table class="ttd-table">
            <tr>
                <td class="ttd-kiri"></td>
                <td class="ttd-kanan">
                    Semarang, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                    Manager / Owner,
                    <div class="ttd-space"></div>
                    <strong>( ........................................ )</strong>
                </td>
            </tr>
        </table>
    @endif

</body>
</html>