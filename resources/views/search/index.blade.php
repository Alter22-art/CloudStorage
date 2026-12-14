
@extends('layouts.app')

@section('title', 'Pencarian File')

@section('content')
<div class="search-page">

<div class="mb-4">
    <a href="{{ route('dashboard') }}"
       class="text-decoration-none">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Dashboard
    </a>
</div>

<h3 class="fw-bold mb-3">
    <i class="bi bi-search text-primary"></i>
    Pencarian File
</h3>

{{-- FORM PENCARIAN --}}
<div class="stat-card mb-4">

    <form action="{{ route('search.index') }}" method="GET">

        <div class="input-group">

            <input type="text"
                   name="q"
                   class="form-control"
                   placeholder="Masukkan nama file..."
                   value="{{ $keyword }}"
                   autofocus>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i>
                Cari File
            </button>

        </div>

    </form>

</div>

{{-- HASIL PENCARIAN --}}
<div class="stat-card">

    <h5 class="fw-bold mb-3">
        Hasil Pencarian

        @if($keyword)
            <small class="text-secondary">
                untuk "{{ $keyword }}"
            </small>
        @endif
    </h5>

    @forelse($files as $file)

        <div class="d-flex align-items-center justify-content-between border-bottom py-3">

            <div>

                <i class="bi bi-file-earmark-text text-primary fs-4 me-2"></i>

                <strong>{{ $file->original_name }}</strong>

                <br>

                <small class="text-secondary">

                    Bucket:
                    {{ $file->bucket->name }}

                    |

                    Folder:

                    @if($file->folder)
                        {{ $file->folder->name }}
                    @else
                        Folder Utama
                    @endif

                    |

                    {{ number_format($file->size / 1024, 2) }} KB

                </small>

            </div>

            <a href="{{ route('files.download', $file->id) }}"
               class="btn btn-outline-primary btn-sm">

                <i class="bi bi-download"></i>
                Download

            </a>

        </div>

    @empty

        <div class="text-center py-4">

            <i class="bi bi-search fs-1 text-secondary"></i>

            <p class="text-secondary mt-2 mb-0">
                @if($keyword)
                    File "{{ $keyword }}" tidak ditemukan.
                @else
                    Masukkan nama file untuk memulai pencarian.
                @endif
            </p>

        </div>

    @endforelse

    {{-- PAGINATION --}}
    <div class="mt-3">
        {{ $files->links() }}
    </div>

</div>

</div>

@endsection
