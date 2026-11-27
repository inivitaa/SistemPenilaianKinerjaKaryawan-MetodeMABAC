@extends('layouts.app')

@section('title', 'Kriteria & Bobot')

@section('content')

<div class="dashboard-header">
    <div>
        <h1>Kriteria &amp; Bobot</h1>
        <p>Kelola kriteria yang digunakan dalam penilaian kinerja karyawan.</p>
    </div>
</div>

{{-- Notifikasi Error Validasi Total Bobot --}}
@if ($errors->any())
    <div style="margin: 0 0 20px; padding: 14px 18px; background-color: #fef2f2; color: #991b1b; border: 1px solid #fecaca; border-left: 5px solid #dc2626; border-radius: 10px; font-size: 14px; font-weight: 600;">
        {{ $errors->first() }}
    </div>
@endif

<div class="activity-section">
    {{-- Header Card dengan Tombol + Tambah Kriteria di Dalam Tabel --}}
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; margin-bottom: 16px;">
        <div class="section-heading">
            <h2>Daftar Kriteria</h2>
            <p>Ubah nama kriteria, bobot, atau jenis secara langsung. Total seluruh bobot wajib tepat <strong>100%</strong>.</p>
        </div>

        <a href="{{ url('/kriteria/create') }}" class="btn-add-employee">
            + Tambah Kriteria
        </a>
    </div>

    <form action="{{ url('/kriteria/bulk-update') }}" method="POST" id="form-bulk-kriteria">
        @csrf
        @method('PUT')

        <div class="employee-table-wrapper">
            <table class="employee-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">Kode</th>
                        <th>Nama Kriteria</th>
                        <th style="width: 140px;">Bobot (%)</th>
                        <th style="width: 150px;">Jenis</th>
                        <th style="text-align: center; width: 110px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kriteria as $item)
                        <tr>
                            <td style="font-weight: 700; color: #1f2937;">
                                {{ $item->kode }}
                            </td>

                            <td>
                                <input
                                    type="text"
                                    name="kriteria[{{ $item->id }}][nama_kriteria]"
                                    value="{{ old('kriteria.' . $item->id . '.nama_kriteria', $item->nama_kriteria) }}"
                                    required
                                    style="width: 100%; padding: 8px 12px; border: 1px solid #d6d3d1; border-radius: 6px; font-size: 13.5px; color: #1f2937; box-sizing: border-box;"
                                >
                            </td>

                            <td>
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <input
                                        type="number"
                                        step="any"
                                        min="1"
                                        max="100"
                                        name="kriteria[{{ $item->id }}][bobot]"
                                        value="{{ old('kriteria.' . $item->id . '.bobot', number_format($item->bobot, 0, '.', '')) }}"
                                        class="input-bobot-kriteria"
                                        required
                                        style="width: 85px; padding: 8px 10px; border: 1px solid #d6d3d1; border-radius: 6px; font-size: 13.5px; font-weight: 600; color: #1f2937; text-align: center;"
                                    >
                                    <span style="font-weight: 600; color: #57534e;">%</span>
                                </div>
                            </td>

                            <td>
                                <select
                                    name="kriteria[{{ $item->id }}][jenis]"
                                    style="width: 100%; padding: 8px 10px; border: 1px solid #d6d3d1; border-radius: 6px; font-size: 13.5px; color: #1f2937; background-color: #ffffff;"
                                >
                                    <option value="benefit" {{ old('kriteria.' . $item->id . '.jenis', $item->jenis) == 'benefit' ? 'selected' : '' }}>
                                        Benefit
                                    </option>
                                    <option value="cost" {{ old('kriteria.' . $item->id . '.jenis', $item->jenis) == 'cost' ? 'selected' : '' }}>
                                        Cost
                                    </option>
                                </select>
                            </td>

                            <td style="text-align: center;">
                                <button
                                    type="button"
                                    class="btn-delete"
                                    onclick="hapusKriteria('{{ url('/kriteria/' . $item->id) }}')"
                                >
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 24px; color: #a8a29e;">
                                Belum ada data kriteria.
                            </td>
                        </tr>
                    @endforelse

                    @if(!$kriteria->isEmpty())
                        <tr style="background-color: #fafaf9; font-weight: 700;">
                            <th colspan="2" style="color: #1f2937;">Total Bobot Keseluruhan</th>
                            <th>
                                <span id="tampilan-total-bobot" style="font-size: 15px; color: #166534;">
                                    {{ number_format($kriteria->sum('bobot'), 0) }}%
                                </span>
                                <div id="pesan-status-bobot" style="font-size: 11px; font-weight: 600; margin-top: 2px; color: #166534;">
                                    ✓ Valid (100%)
                                </div>
                            </th>
                            <th>-</th>
                            <th>-</th>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        @if(!$kriteria->isEmpty())
            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 12px; margin-top: 20px;">
                <button type="submit" id="btn-simpan-kriteria" class="btn-save">
                    Simpan Perubahan Kriteria &amp; Bobot
                </button>
            </div>
        @endif
    </form>
</div>

{{-- Form Hapus Tersembunyi (Agar tidak terjadi nested form) --}}
<form id="form-hapus-kriteria" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<div class="activity-section">
    <div class="section-heading">
        <h2>Skala Penilaian</h2>
        <p>Pilih kriteria untuk melihat panduan nilai 1–5.</p>
    </div>

    @foreach ($kriteria as $item)
        <div style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 12px;">
                <h3 style="margin: 0;">
                    {{ $item->kode }} — {{ $item->nama_kriteria }}
                </h3>
                <a
                    href="{{ url('/kriteria/' . $item->id . '/skala') }}"
                    class="btn-edit"
                >
                    Edit Skala
                </a>
            </div>

            <div class="employee-table-wrapper">
                <table class="employee-table">
                    <thead>
                        <tr>
                            <th style="width: 100px;">Nilai</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($item->skalaPenilaian as $skala)
                            <tr>
                                <td>{{ $skala->nilai }}</td>
                                <td>{{ $skala->deskripsi }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2">
                                    Belum ada rubrik untuk kriteria ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</div>

<script>
    function hitungTotalBobot() {
        const inputs = document.querySelectorAll('.input-bobot-kriteria');
        const tampilanTotal = document.getElementById('tampilan-total-bobot');
        const pesanStatus = document.getElementById('pesan-status-bobot');
        const btnSimpan = document.getElementById('btn-simpan-kriteria');

        if (!tampilanTotal || !pesanStatus || !btnSimpan) return;

        let total = 0;
        inputs.forEach(input => {
            const val = parseFloat(input.value);
            if (!isNaN(val)) {
                total += val;
            }
        });

        // Bulatkan 2 angka di belakang koma untuk menghindari floating error
        total = Math.round(total * 100) / 100;
        tampilanTotal.textContent = total + '%';

        if (total === 100) {
            tampilanTotal.style.color = '#166534';
            pesanStatus.style.color = '#166534';
            pesanStatus.textContent = '✓ Valid (100%)';
            btnSimpan.disabled = false;
            btnSimpan.style.opacity = '1';
            btnSimpan.style.cursor = 'pointer';
        } else {
            tampilanTotal.style.color = '#dc2626';
            pesanStatus.style.color = '#dc2626';
            const selisih = Math.round((100 - total) * 100) / 100;
            pesanStatus.textContent = total < 100
                ? 'Kurang ' + selisih + '% (Harus 100%)'
                : 'Lebih ' + Math.abs(selisih) + '% (Harus 100%)';
            btnSimpan.disabled = true;
            btnSimpan.style.opacity = '0.5';
            btnSimpan.style.cursor = 'not-allowed';
        }
    }

    function hapusKriteria(url) {
        const formHapus = document.getElementById('form-hapus-kriteria');
        formHapus.action = url;
        showCustomConfirm('Yakin ingin menghapus kriteria ini?', formHapus);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const inputs = document.querySelectorAll('.input-bobot-kriteria');
        inputs.forEach(input => {
            input.addEventListener('input', hitungTotalBobot);
        });
        hitungTotalBobot();
    });
</script>

@endsection