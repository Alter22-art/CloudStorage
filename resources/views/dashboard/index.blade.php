@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_context', 'Ringkasan Kapasitas & Bucket Penyimpanan')

@section('content')

@php
    $formatBytes = function ($bytes) {
        $bytes = (float) ($bytes ?? 0);
        if ($bytes <= 0) {
            return '0.00 MB';
        }
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }
        return number_format($bytes / 1048576, 2) . ' MB';
    };

    $colors = [
        ['bg' => 'rgba(96,165,250,.14)', 'color' => '#7fb0ff'],
        ['bg' => 'rgba(74,222,128,.14)', 'color' => '#4ade80'],
        ['bg' => 'rgba(251,191,92,.14)', 'color' => '#fbbf5c'],
        ['bg' => 'rgba(192,132,252,.14)', 'color' => '#c79bff'],
        ['bg' => 'rgba(251,113,133,.14)', 'color' => '#fb7f95'],
        ['bg' => 'rgba(34,211,238,.14)', 'color' => '#4fd6ee'],
    ];

    $bucketMeta = function ($name) {
        return match ($name) {
            'bucket-akademik' => [
                'icon' => 'bi-mortarboard-fill',
                'tag' => 'Mahasiswa',
            ],
            'bucket-dosen' => [
                'icon' => 'bi-person-badge-fill',
                'tag' => 'Dosen',
            ],
            'bucket-materi' => [
                'icon' => 'bi-journal-bookmark-fill',
                'tag' => 'Perkuliahan',
            ],
            'bucket-administrasi' => [
                'icon' => 'bi-file-earmark-check-fill',
                'tag' => 'Administrasi',
            ],
            'bucket-arsip' => [
                'icon' => 'bi-archive-fill',
                'tag' => 'Arsip',
            ],
            default => [
                'icon' => 'bi-folder-fill',
                'tag' => 'Bucket',
            ],
        };
    };
@endphp

<style>
    .dash-page {
        padding: 10px 5px 30px;
        color: var(--text-main);
    }

    .dash-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .dash-title {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 4px;
        color: var(--text-main);
    }

    .dash-subtitle {
        color: var(--text-muted);
        font-size: 14px;
        margin: 0;
    }

    .stat-card {
        height: 100%;
        border: 1px solid var(--border-subtle);
        border-radius: 14px;
        background: var(--bg-surface);
        padding: 20px;
        transition: .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        border-color: var(--accent-primary);
        box-shadow: 0 8px 20px rgba(15, 23, 42, .05);
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 20px;
        flex-shrink: 0;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.2;
    }

    .dash-section-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 32px;
        margin-bottom: 16px;
    }

    .dash-toolbar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 22px;
    }

    .dash-search {
        position: relative;
        flex: 1;
        min-width: 220px;
    }

    .dash-search i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-faint);
    }

    .dash-search input {
        width: 100%;
        padding: 11px 15px 11px 42px;
        border: 1px solid var(--border-subtle);
        border-radius: 10px;
        outline: none;
        background: var(--bg-surface);
    }

    .dash-search input:focus {
        border-color: var(--accent-primary);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .1);
    }

    .dash-bucket-card {
        height: 100%;
        border: 1px solid var(--border-subtle);
        border-radius: 14px;
        background: var(--bg-surface);
        padding: 18px;
        transition: .2s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .dash-bucket-card:hover {
        transform: translateY(-3px);
        border-color: var(--accent-primary);
        box-shadow: 0 8px 24px rgba(15, 23, 42, .07);
    }

    .dash-bucket-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }

    .dash-bucket-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 25px;
        flex-shrink: 0;
    }

    .dash-bucket-card h5 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 6px;
        color: var(--text-main);
        word-break: break-word;
    }

    .dash-bucket-desc {
        color: var(--text-muted);
        font-size: 13px;
        margin-bottom: 18px;
    }

    .dash-bucket-footer {
        border-top: 1px solid var(--border-subtle);
        padding-top: 14px;
    }

    .dash-bucket-stats {
        display: flex;
        gap: 18px;
        color: var(--text-muted);
        font-size: 12px;
        margin-bottom: 14px;
    }

    .dash-bucket-stats i {
        margin-right: 5px;
    }

    .dash-empty {
        text-align: center;
        padding: 60px 20px;
        background: var(--bg-surface);
        border: 1px dashed var(--border-strong);
        border-radius: 15px;
    }

    .dash-empty-icon {
        font-size: 52px;
        color: var(--text-faint);
        margin-bottom: 12px;
    }

    /* Mode List View */
    .dash-list-mode .dash-bucket-item {
        width: 100%;
    }

    .dash-list-mode .dash-bucket-card {
        flex-direction: row;
        align-items: center;
        gap: 20px;
        padding: 14px 20px;
    }

    .dash-list-mode .dash-bucket-top {
        margin: 0;
    }

    .dash-list-mode .dash-bucket-body {
        flex: 1;
        min-width: 0;
    }

    .dash-list-mode .dash-bucket-desc {
        margin: 0;
    }

    .dash-list-mode .dash-bucket-footer {
        border-top: none;
        padding-top: 0;
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .dash-list-mode .dash-bucket-stats {
        margin-bottom: 0;
        min-width: 145px;
    }

    @media (max-width: 576px) {
        .dash-title {
            font-size: 22px;
        }

        .stat-value {
            font-size: 24px;
        }

        .dash-toolbar {
            align-items: stretch;
        }

        .dash-search {
            flex-basis: 100%;
        }

        .dash-list-mode .dash-bucket-card {
            flex-wrap: wrap;
        }

        .dash-list-mode .dash-bucket-footer {
            width: 100%;
            flex-wrap: wrap;
            padding-left: 72px;
        }
    }
</style>

<div class="dash-page">

    {{-- Header --}}
    <div class="dash-header">
        <div>
            <h2 class="dash-title">Dashboard Penyimpanan</h2>
            <p class="dash-subtitle">
                Pantau statistik bucket, struktur folder, dan dokumen akademik secara terpusat.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('search.index') }}" class="btn btn-light border px-3 py-2">
                <i class="bi bi-search me-1"></i>
                Cari File
            </a>
            <a href="{{ route('buckets.index') }}" class="btn btn-primary px-4 py-2">
                <i class="bi bi-hdd-stack me-1"></i>
                Kelola Buckets
            </a>
        </div>
    </div>

    {{-- Kartu Statistik --}}
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-secondary fw-semibold small">Total Bucket</span>
                    <div class="stat-icon" style="background: rgba(96,165,250,.14); color: #7fb0ff;">
                        <i class="bi bi-hdd-stack"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $totalBuckets }}</div>
                <div class="small text-secondary mt-1">Bucket penyimpanan aktif</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-secondary fw-semibold small">Total Folder</span>
                    <div class="stat-icon" style="background: rgba(251,191,92,.14); color: #fbbf5c;">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $totalFolders }}</div>
                <div class="small text-secondary mt-1">Folder &amp; subfolder tersusun</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-secondary fw-semibold small">Total File</span>
                    <div class="stat-icon" style="background: rgba(129,161,255,.14); color: #8fabff;">
                        <i class="bi bi-files"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $totalFiles }}</div>
                <div class="small text-secondary mt-1">Dokumen tersimpan di cloud</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-secondary fw-semibold small">Total Penyimpanan</span>
                    <div class="stat-icon" style="background: rgba(74,222,128,.14); color: #4ade80;">
                        <i class="bi bi-cloud-check"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $formatBytes($totalStorage) }}</div>
                <div class="small text-secondary mt-1">Akumulasi ukuran seluruh file</div>
            </div>
        </div>
    </div>

    {{-- Section Header Daftar Bucket --}}
    <div class="dash-section-head">
        <div>
            <h5 class="fw-bold mb-1" style="color: var(--text-main);">Daftar Bucket Penyimpanan</h5>
            <p class="dash-subtitle">
                Pilih bucket untuk melihat folder dan mengunggah berkas.
            </p>
        </div>

        <a href="{{ route('buckets.index') }}" class="btn btn-sm btn-light border px-3 py-2 fw-semibold">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    {{-- Toolbar Pencarian & View Toggle --}}
    <div class="dash-toolbar">
        <div class="dash-search">
            <i class="bi bi-search"></i>
            <input type="text" id="dashBucketSearch" placeholder="Cari nama atau kategori bucket...">
        </div>

        <button type="button" class="btn btn-primary border" id="dashGridBtn" title="Grid View">
            <i class="bi bi-grid-3x3-gap"></i>
        </button>

        <button type="button" class="btn btn-light border" id="dashListBtn" title="List View">
            <i class="bi bi-list-ul"></i>
        </button>
    </div>

    {{-- Daftar Bucket --}}
    <div class="row g-3" id="dashBucketContainer">
        @forelse($buckets as $index => $bucket)
            @php
                $color = $colors[$index % count($colors)];
                $meta = $bucketMeta($bucket->name);
            @endphp

            <div class="col-12 col-md-6 col-xl-4 dash-bucket-item"
                data-search="{{ strtolower($bucket->name . ' ' . $meta['tag']) }}">

                <div class="dash-bucket-card">
                    <div>
                        <div class="dash-bucket-top">
                            <div class="dash-bucket-icon"
                                style="background: {{ $color['bg'] }}; color: {{ $color['color'] }};">
                                <i class="bi {{ $meta['icon'] }}"></i>
                            </div>

                            <span class="badge rounded-pill bg-light text-secondary border fw-medium px-3 py-2">
                                {{ $meta['tag'] }}
                            </span>
                        </div>

                        <div class="dash-bucket-body">
                            <h5>{{ $bucket->name }}</h5>
                            <p class="dash-bucket-desc">
                                {{ $bucket->description ?: 'Bucket penyimpanan dokumen institusi pendidikan.' }}
                            </p>
                        </div>
                    </div>

                    <div class="dash-bucket-footer">
                        <div class="dash-bucket-stats">
                            <span>
                                <i class="bi bi-folder2"></i>
                                {{ $bucket->folders_count }} Folder
                            </span>
                            <span>
                                <i class="bi bi-file-earmark"></i>
                                {{ $bucket->files_count }} File
                            </span>
                        </div>

                        <a href="{{ route('buckets.show', $bucket->id) }}" class="btn btn-primary btn-sm px-3 py-2">
                            Buka Bucket <i class="bi bi-arrow-right-short ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12" id="dashEmptyBucket">
                <div class="dash-empty">
                    <div class="dash-empty-icon">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                    <h5 class="fw-bold">Belum Ada Bucket</h5>
                    <p class="text-muted mb-3">
                        Data bucket belum ditemukan pada basis data.
                    </p>
                    <a href="{{ route('buckets.index') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        Kelola Bucket
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pesan Pencarian Kosong --}}
    <div class="dash-empty mt-3 d-none" id="dashSearchEmpty">
        <div class="dash-empty-icon">
            <i class="bi bi-search"></i>
        </div>
        <h5 class="fw-bold">Bucket Tidak Ditemukan</h5>
        <p class="text-muted mb-0">
            Coba gunakan kata kunci nama atau kategori bucket yang berbeda.
        </p>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('dashBucketSearch');
    const bucketContainer = document.getElementById('dashBucketContainer');
    const bucketItems = document.querySelectorAll('.dash-bucket-item');
    const searchEmpty = document.getElementById('dashSearchEmpty');

    const gridBtn = document.getElementById('dashGridBtn');
    const listBtn = document.getElementById('dashListBtn');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            let visibleCount = 0;

            bucketItems.forEach(function (item) {
                const hay = item.dataset.search || '';
                if (hay.includes(keyword)) {
                    item.classList.remove('d-none');
                    visibleCount++;
                } else {
                    item.classList.add('d-none');
                }
            });

            if (searchEmpty) {
                searchEmpty.classList.toggle(
                    'd-none',
                    visibleCount > 0 || keyword === '' || bucketItems.length === 0
                );
            }
        });
    }

    if (gridBtn && listBtn && bucketContainer) {
        gridBtn.addEventListener('click', function () {
            bucketContainer.classList.remove('dash-list-mode');

            bucketItems.forEach(function (item) {
                item.className = 'col-12 col-md-6 col-xl-4 dash-bucket-item' +
                    (item.classList.contains('d-none') ? ' d-none' : '');
            });

            gridBtn.classList.add('btn-primary');
            gridBtn.classList.remove('btn-light');

            listBtn.classList.remove('btn-primary');
            listBtn.classList.add('btn-light');
        });

        listBtn.addEventListener('click', function () {
            bucketContainer.classList.add('dash-list-mode');

            bucketItems.forEach(function (item) {
                item.className = 'col-12 dash-bucket-item' +
                    (item.classList.contains('d-none') ? ' d-none' : '');
            });

            listBtn.classList.add('btn-primary');
            listBtn.classList.remove('btn-light');

            gridBtn.classList.remove('btn-primary');
            gridBtn.classList.add('btn-light');
        });
    }
});
</script>

@endsection