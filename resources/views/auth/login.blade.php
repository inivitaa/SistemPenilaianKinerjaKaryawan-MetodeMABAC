<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SPK Penilaian Kinerja Karyawan | Dapoer Cageur</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #6b0000 0%, #8b0000 50%, #4a0000 100%);
            padding: 24px;
        }
        .auth-wrapper {
            width: 100%;
            max-width: 960px;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            background-color: #ffffff;
            border-radius: 18px;
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.4);
            overflow: hidden;
        }
        /* Kolom Kiri: Penjelasan Metode MABAC */
        .info-panel {
            background: linear-gradient(160deg, #7f1d1d 0%, #5c0a0a 100%);
            color: #ffffff;
            padding: 38px 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 4px solid #facc15;
        }
        .info-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: rgba(250, 204, 21, 0.16);
            border: 1px solid rgba(250, 204, 21, 0.45);
            color: #fde047;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.4px;
            padding: 6px 12px;
            border-radius: 999px;
            margin-bottom: 18px;
            width: fit-content;
        }
        .info-panel h2 {
            font-size: 23px;
            font-weight: 700;
            line-height: 1.35;
            margin-bottom: 12px;
            color: #ffffff;
        }
        .info-panel .lead {
            font-size: 13.5px;
            line-height: 1.65;
            color: #f3f4f6;
            margin-bottom: 22px;
        }
        .mabac-box {
            background-color: rgba(0, 0, 0, 0.22);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            padding: 18px 20px;
        }
        .mabac-box h3 {
            font-size: 14px;
            font-weight: 700;
            color: #facc15;
            margin-bottom: 12px;
            letter-spacing: 0.2px;
        }
        .step-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .step-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 12.8px;
            line-height: 1.5;
            color: #e5e7eb;
        }
        .step-num {
            min-width: 22px;
            height: 22px;
            border-radius: 6px;
            background-color: #facc15;
            color: #7f1d1d;
            font-weight: 800;
            font-size: 11.5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 1px;
        }
        .criteria-tags {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
        }
        .criteria-tags p {
            font-size: 12px;
            color: #fde68a;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .tag-group {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .tag-item {
            font-size: 11.5px;
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            padding: 4px 10px;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        /* Kolom Kanan: Form Login */
        .login-panel {
            padding: 38px 34px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: #ffffff;
        }
        .login-top {
            text-align: center;
            margin-bottom: 24px;
        }
        .brand-badge {
            width: 52px;
            height: 52px;
            background-color: #facc15;
            color: #7f1d1d;
            font-weight: 800;
            font-size: 19px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            box-shadow: 0 4px 10px rgba(127, 29, 29, 0.18);
        }
        .login-top h1 {
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
        }
        .login-subtitle {
            color: #6b7280;
            font-size: 13px;
            margin-top: 6px;
            line-height: 1.5;
        }
        .error-alert {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-left: 4px solid #dc2626;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            color: #111827;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus {
            outline: none;
            border-color: #800000;
            box-shadow: 0 0 0 3px rgba(128, 0, 0, 0.12);
        }
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            font-size: 13px;
            color: #4b5563;
        }
        .remember-row label {
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: #800000;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
        }
        .btn-login:hover {
            background-color: #660000;
        }
        .btn-login:active {
            transform: scale(0.99);
        }
        .login-footer {
            text-align: center;
            margin-top: 22px;
            font-size: 12px;
            color: #9ca3af;
        }

        /* Responsif untuk Tablet & HP */
        @media (max-width: 820px) {
            .auth-wrapper {
                grid-template-columns: 1fr;
                max-width: 460px;
            }
            .info-panel {
                padding: 28px 24px;
                border-right: none;
                border-bottom: 4px solid #facc15;
            }
            .login-panel {
                padding: 28px 24px;
            }
        }
    </style>
</head>
<body>

    <div class="auth-wrapper">
        <!-- Kolom Kiri: Penjelasan Metode MABAC -->
        <div class="info-panel">
            <div>
                <div class="info-badge">SPK PENILAIAN KINERJA KARYAWAN</div>
                <h2>Metode MABAC (Multi-Attributive Border Approximation Area Comparison)</h2>
                <p class="lead">
                <strong>MABAC</strong> merupakan metode pengambilan keputusan multikriteria yang menentukan peringkat alternatif berdasarkan perhitungan jarak setiap nilai fungsi kriteria terhadap area perkiraan batas (<em>Border Approximation Area</em>).
                Melalui pendekatan perbandingan area batas atas dan bawah, metode ini menghasilkan evaluasi kinerja yang objektif, terukur, dan konsisten dalam mendukung pengambilan keputusan penilaian karyawan.
            </p>

                <div class="mabac-box">
                    <h3>Tahapan Perhitungan MABAC:</h3>
                    <ul class="step-list">
                        <li>
                            <span class="step-num">1</span>
                            <span><strong>Matriks Keputusan Awal (X):</strong> Menghimpun skor penilaian tiap karyawan pada seluruh kriteria.</span>
                        </li>
                        <li>
                            <span class="step-num">2</span>
                            <span><strong>Normalisasi Matriks (N):</strong> Menyetarakan skala nilai berdasarkan atribut <em>Benefit</em> maupun <em>Cost</em>.</span>
                        </li>
                        <li>
                            <span class="step-num">3</span>
                            <span><strong>Matriks Tertimbang (V):</strong> Mengalikan nilai normalisasi dengan bobot masing-masing kriteria.</span>
                        </li>
                        <li>
                            <span class="step-num">4</span>
                            <span><strong>Area Perkiraan Batas (G) & Jarak (Q):</strong> Menghitung batas kriteria dan selisih jarak tiap alternatif untuk perankingan akhir.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="criteria-tags">
                <p>Kriteria Penilaian Aktif:</p>
                <div class="tag-group">
                    <span class="tag-item">C1 Disiplin</span>
                    <span class="tag-item">C2 Kualitas Kerja</span>
                    <span class="tag-item">C3 Tanggung Jawab</span>
                    <span class="tag-item">C4 Inisiatif</span>
                    <span class="tag-item">C5 Kerja Sama</span>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Form Login -->
        <div class="login-panel">
            <div class="login-top">
                <div class="brand-badge">SPK</div>
                <h1>Masuk ke Sistem</h1>
                <p class="login-subtitle">
                    Gunakan akun Manager / Owner Dapoer Cageur untuk mengelola data dan perhitungan kinerja karyawan.
                </p>
            </div>

            @if ($errors->any())
                <div class="error-alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <div class="remember-row">
                    <label>
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                </div>

                <button type="submit" class="btn-login">
                    Masuk ke Sistem
                </button>
            </form>

            <div class="login-footer">
                &copy; 2026 — SPK Metode MABAC
            </div>
        </div>
    </div>

</body>
</html>