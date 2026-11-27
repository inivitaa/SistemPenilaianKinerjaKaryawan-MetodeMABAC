@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
    <div class="dashboard-header">
        <div>
            <h1>Profil Pengguna</h1>
            <p>Kelola informasi akun dan ubah kata sandi pengguna sistem.</p>
        </div>
    </div>

        <div class="activity-section" style="margin-top: 10px; margin-bottom: 40px;">        <div class="section-heading">
            <h2>Informasi Akun</h2>
            <p>Perubahan email atau password akan langsung berlaku pada sesi login berikutnya.</p>
        </div>

        @if ($errors->any())
            <div style="margin-top: 16px; padding: 12px 16px; background: #fef2f2; border-left: 4px solid #dc2626; color: #991b1b; border-radius: 8px; font-size: 13.5px;">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" class="employee-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Pengguna / Jabatan</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email Login</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <hr style="border: none; border-top: 1px solid #e7e5e4; margin: 24px 0;">

            <div class="form-group">
                <label for="password">Password Baru <span style="font-weight: normal; color: #78716c;">(Kosongkan jika tidak ingin mengganti password)</span></label>
                <input type="password" id="password" name="password" placeholder="Minimal 6 karakter">
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
            </div>

            <div class="form-buttons">
                <a href="{{ route('dashboard') }}" class="btn-cancel">Kembali</a>
                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection