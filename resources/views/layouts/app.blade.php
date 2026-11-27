<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SPK Penilaian Kinerja Karyawan')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="app">
        <!-- Sidebar -->
        
        <aside class="sidebar">
            <div class="mobile-header">
                <div class="brand">
                    <div class="brand-icon">SPK</div>
                    <div class="brand-text">
                        <h2>SPK</h2>
                        <p>Kinerja Karyawan</p>
                    </div>
                </div>

                <button
                    type="button"
                    class="hamburger-button"
                    id="hamburgerButton"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="sidebarNav"
                >
                    ☰
                </button>
            </div>

            <p class="menu-label">MENU UTAMA</p>

            <nav class="sidebar-nav" id="sidebarNav">
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">
                    <span>📊</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ url('/karyawan') }}" class="{{ request()->is('karyawan') ? 'active' : '' }}">
                    <span>👥</span>
                    <span>Data Karyawan</span>
                </a>

                <a href="{{ url('/penilaian') }}" class="{{ request()->is('penilaian') ? 'active' : '' }}">
                    <span>📝</span>
                    <span>Penilaian Karyawan</span>
                </a>

                <a href="{{ url('/kriteria') }}" class="{{ request()->is('kriteria') ? 'active' : '' }}">
                    <span>⚖️</span>
                    <span>Kriteria &amp; Bobot</span>
                </a>

                <a href="{{ url('/perhitungan') }}" class="{{ request()->is('perhitungan') ? 'active' : '' }}">
                    <span>📈</span>
                    <span>Perhitungan MABAC</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                Sistem Pendukung Keputusan
            </div>
        </aside>


        <!-- Konten utama -->
        <main class="main-content">
            <!-- Header Atas / Topbar -->
            <header class="topbar">
                <div class="topbar-left">
                    <span class="system-title">Sistem Pendukung Keputusan — Metode MABAC</span>
                </div>
                <div class="topbar-right" style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                    <a href="{{ route('profile.edit') }}" class="user-profile" title="Kelola Profil & Password" style="text-decoration: none; padding: 6px 10px; border-radius: 10px; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f3f4f6'" onmouseout="this.style.backgroundColor='transparent'">
                        <div class="user-avatar">{{ strtoupper(substr(Auth::user()->email ?? 'A', 0, 1)) }}</div>
                        <div class="user-info">
                            <span class="user-name">{{ Auth::user()->email ?? 'admin@dapoercageur.com' }}</span>
                            <span class="user-role">{{ Auth::user()->name ?? 'Manager / Owner' }} • Edit Profil</span>
                        </div>
                    </a>

                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin ingin keluar dari sistem?')">
                        @csrf
                        <button
                            type="submit"
                            style="background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; padding: 7px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: background-color 0.2s;"
                            onmouseover="this.style.backgroundColor='#fecaca'"
                            onmouseout="this.style.backgroundColor='#fee2e2'"
                        >
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <!-- Area Konten Halaman -->
            <div class="content-body">
                @if (session('success'))
                    <div id="globalAlertSuccess" style="margin-bottom: 20px; padding: 14px 18px; background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; border-left: 5px solid #16a34a; border-radius: 10px; display: flex; align-items: center; justify-content: space-between; gap: 12px; font-size: 14px; font-weight: 600;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="width: 24px; height: 24px; border-radius: 50%; background: #16a34a; color: #ffffff; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800; flex-shrink: 0;">✓</span>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="document.getElementById('globalAlertSuccess').remove()" style="background: none; border: none; color: #065f46; font-size: 18px; cursor: pointer; line-height: 1;">&times;</button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>


<!-- Custom Modal Konfirmasi (Pengganti "localhost says") -->
<div id="customConfirmModal" style="display: none; position: fixed; inset: 0; background: rgba(17, 24, 39, 0.55); z-index: 9999; align-items: center; justify-content: center; padding: 16px;">
    <div style="background: #ffffff; width: 100%; max-width: 390px; border-radius: 14px; overflow: hidden; box-shadow: 0 20px 35px rgba(0,0,0,0.25); animation: modalPop 0.16s ease-out;">
        <div style="background: #800000; color: #ffffff; padding: 14px 20px; border-bottom: 3px solid #facc15; font-weight: 700; font-size: 15px;">
            Konfirmasi Tindakan
        </div>
        <div style="padding: 20px; color: #374151; font-size: 14px; line-height: 1.5;" id="customConfirmMessage">
            Apakah Anda yakin ingin melanjutkan?
        </div>
        <div style="padding: 12px 20px 18px; display: flex; justify-content: flex-end; gap: 10px;">
            <button type="button" id="customConfirmCancel" style="padding: 8px 16px; border-radius: 8px; border: 1px solid #d1d5db; background: #f9fafb; color: #374151; font-weight: 600; font-size: 13.5px; cursor: pointer;">
                Batal
            </button>
            <button type="button" id="customConfirmOk" style="padding: 8px 16px; border-radius: 8px; border: none; background: #800000; color: #ffffff; font-weight: 700; font-size: 13.5px; cursor: pointer;">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>

<style>
@keyframes modalPop {
    from { transform: scale(0.95); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
</style>

<script>
    let pendingForm = null;

    function showCustomConfirm(message, formElement) {
        pendingForm = formElement;
        document.getElementById('customConfirmMessage').textContent = message;
        document.getElementById('customConfirmModal').style.display = 'flex';
    }

    document.getElementById('customConfirmCancel').addEventListener('click', function () {
        document.getElementById('customConfirmModal').style.display = 'none';
        pendingForm = null;
    });

    document.getElementById('customConfirmOk').addEventListener('click', function () {
        document.getElementById('customConfirmModal').style.display = 'none';
        if (pendingForm) {
            pendingForm.submit();
        }
    });

    // Otomatis tangkap semua form yang masih memakai onsubmit="return confirm('...')"
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form[onsubmit*="confirm("]').forEach(function (form) {
            const attr = form.getAttribute('onsubmit');
            const match = attr.match(/confirm\(['"](.+?)['"]\)/);
            const message = match ? match[1] : 'Apakah Anda yakin?';
            form.removeAttribute('onsubmit');
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                showCustomConfirm(message, form);
            });
        });
    });
</script>
</body>
</html>