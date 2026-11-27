@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')
    <div class="dashboard-header">
        <div>
            <h1>Data Karyawan</h1>
            <p>Kelola data karyawan yang bekerja.</p>
        </div>
    </div>

    @if (session('error'))
        <div class="success-message" style="background: #fff1f0; color: #b42318;">
            {{ session('error') }}
        </div>
    @endif

    <div class="activity-section">
        <div class="employee-header">
            <div class="section-heading">
                <h2>Daftar Karyawan</h2>
                <p>Data karyawan yang telah terdaftar di sistem.</p>
            </div>

            <div class="employee-actions">
                <a href="{{ url('/karyawan/create') }}" class="btn-add-employee">
                    + Tambah Karyawan
                </a>
            </div>
        </div>

        <form id="filterForm" method="GET" action="{{ url('/karyawan') }}" onsubmit="return false;" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 20px; padding-top: 16px; border-top: 1px solid #f5f5f4; margin-bottom: 18px;">
            <div style="position: relative; display: flex; align-items: center; margin: 0;">
                <input
                    type="text"
                    id="searchInput"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Ketik nama, alamat, atau no. HP..."
                    autocomplete="off"
                    style="width: 280px; height: 38px; padding: 0 34px 0 14px; border: 1px solid #d6d3d1; border-radius: 8px; font-size: 13.5px; color: #1f2937; background-color: #ffffff; box-sizing: border-box; outline: none;"
                >
                <button
                    type="button"
                    id="clearSearchBtn"
                    title="Hapus pencarian"
                    style="display: {{ !empty($search) ? 'flex' : 'none' }}; position: absolute; right: 8px; width: 22px; height: 22px; border: none; border-radius: 50%; background: #e7e5e4; color: #57534e; font-size: 13px; font-weight: 700; align-items: center; justify-content: center; cursor: pointer; padding: 0;"
                >
                    ×
                </button>
            </div>

            <div style="display: flex; align-items: center; gap: 8px; font-size: 13.5px; color: #57534e;">
                <span>Tampilkan</span>
                <select
                    id="per_page"
                    name="per_page"
                    style="width: auto; height: 38px; padding: 0 12px; border: 1px solid #d6d3d1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1f2937; background-color: #ffffff; cursor: pointer; outline: none;"
                >
                    <option value="10" {{ ($perPage ?? 10) == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ ($perPage ?? 10) == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ ($perPage ?? 10) == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ ($perPage ?? 10) == 100 ? 'selected' : '' }}>100</option>
                </select>
                <span>data</span>
            </div>
        </form>

        <div id="karyawanResultContainer">
            <div class="employee-table-wrapper">
                <table class="employee-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Karyawan</th>
                            <th>Alamat</th>
                            <th>Nomor HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($karyawan as $index => $item)
                            <tr>
                                <td>{{ $karyawan->firstItem() + $index }}</td>
                                <td>{{ $item->nama_karyawan }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td>{{ $item->nomor_hp }}</td>
                                <td>
                                    <a href="{{ url('/karyawan/' . $item->id . '/edit') }}" class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ url('/karyawan/' . $item->id) }}"
                                        method="POST"
                                        style="display: inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus data karyawan ini?')">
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
                                <td colspan="5" class="empty-table">
                                    {{ !empty($search) ? 'Data karyawan tidak ditemukan untuk kata kunci "' . $search . '".' : 'Belum ada data karyawan.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($karyawan->total() > 0)
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 18px; padding-top: 14px; border-top: 1px solid #f5f5f4; font-size: 13.5px; color: #57534e;">
                    <div>
                        Menampilkan <strong>{{ $karyawan->firstItem() }}</strong> – <strong>{{ $karyawan->lastItem() }}</strong> dari <strong>{{ $karyawan->total() }}</strong> karyawan
                    </div>

                    @if ($karyawan->hasPages())
                        <div style="display: flex; align-items: center; gap: 6px;">
                            @if ($karyawan->onFirstPage())
                                <span style="padding: 6px 12px; border: 1px solid #e7e5e4; border-radius: 8px; color: #a8a29e; background: #fafaf9;">Sebelumnya</span>
                            @else
                                <a href="{{ $karyawan->previousPageUrl() }}" class="ajax-page-link" style="padding: 6px 12px; border: 1px solid #d6d3d1; border-radius: 8px; color: #1f2937; text-decoration: none; background: white; font-weight: 600;">Sebelumnya</a>
                            @endif

                            <span style="padding: 6px 12px; border-radius: 8px; background: #fef3c7; color: #92400e; font-weight: 700;">
                                Hal. {{ $karyawan->currentPage() }} / {{ $karyawan->lastPage() }}
                            </span>

                            @if ($karyawan->hasMorePages())
                                <a href="{{ $karyawan->nextPageUrl() }}" class="ajax-page-link" style="padding: 6px 12px; border: 1px solid #d6d3d1; border-radius: 8px; color: #1f2937; text-decoration: none; background: white; font-weight: 600;">Berikutnya</a>
                            @else
                                <span style="padding: 6px 12px; border: 1px solid #e7e5e4; border-radius: 8px; color: #a8a29e; background: #fafaf9;">Berikutnya</span>
                            @endif
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchInput');
            const perPageSelect = document.getElementById('per_page');
            const clearBtn = document.getElementById('clearSearchBtn');
            const resultContainer = document.getElementById('karyawanResultContainer');
            let debounceTimer = null;

            function fetchKaryawan(customUrl = null) {
                const url = new URL(customUrl || "{{ url('/karyawan') }}", window.location.origin);

                if (!customUrl) {
                    const keyword = searchInput.value.trim();
                    const perPage = perPageSelect.value;

                    if (keyword) {
                        url.searchParams.set('search', keyword);
                    } else {
                        url.searchParams.delete('search');
                    }
                    url.searchParams.set('per_page', perPage);
                }

                clearBtn.style.display = searchInput.value.length > 0 ? 'flex' : 'none';
                resultContainer.style.opacity = '0.6';

                fetch(url.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.text())
                .then(html => {
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const newContent = doc.getElementById('karyawanResultContainer');
                    if (newContent) {
                        resultContainer.innerHTML = newContent.innerHTML;
                    }
                    resultContainer.style.opacity = '1';
                    window.history.replaceState({}, '', url.toString());
                })
                .catch(() => {
                    resultContainer.style.opacity = '1';
                });
            }

            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => fetchKaryawan(), 300);
            });

            perPageSelect.addEventListener('change', function () {
                fetchKaryawan();
            });

            clearBtn.addEventListener('click', function () {
                searchInput.value = '';
                searchInput.focus();
                fetchKaryawan();
            });

            resultContainer.addEventListener('click', function (e) {
                const pageLink = e.target.closest('.ajax-page-link');
                if (pageLink) {
                    e.preventDefault();
                    fetchKaryawan(pageLink.href);
                }
            });
        });
    </script>
@endsection