@extends('layouts.repository')
@section('title', 'Jelajahi karya')
@section('content')
@php($filterLabels = [
    'q' => fn ($v) => '“'.$v.'”',
    'type' => fn ($v) => \App\Support\WorkType::TYPES[$v] ?? $v,
    'year' => fn ($v) => 'Tahun '.$v,
    'publication_type' => fn ($v) => \App\Support\JournalMetadata::TYPES[$v] ?? $v,
    'sinta_rank' => fn ($v) => 'SINTA '.$v,
    'scopus_quartile' => fn ($v) => 'Scopus '.$v,
    'scopus_indexed' => fn ($v) => 'Terindeks Scopus',
    'fakultas_id' => fn ($v) => 'Fakultas: '.($faculties->firstWhere('id', (int) $v)?->nama_fakultas ?? '#'.$v),
    'program_studi_id' => fn ($v) => 'Prodi: '.($programs->firstWhere('id', (int) $v)?->nama ?? '#'.$v),
    'dosen_id' => fn ($v) => 'Dosen: '.($lecturers->firstWhere('id', (int) $v)?->nama ?? '#'.$v),
    'pengindeks_id' => fn ($v) => 'Pengindeks: '.($indexers->firstWhere('id', (int) $v)?->nama ?? '#'.$v),
])
@php($activeFilters = collect(request()->only(array_keys($filterLabels)))->filter(fn ($value) => filled($value) && is_string($value)))
<div class="container search-page">
    <header class="search-page-head">
        <h1>Jelajahi karya</h1>
        <p>{{ number_format($results->total(), 0, ',', '.') }} karya {{ $activeFilters->isNotEmpty() ? 'sesuai pencarian' : 'tersedia untuk publik' }}, diurutkan menurut {{ ['newest' => 'tahun terbaru', 'oldest' => 'tahun terlama', 'title' => 'judul A sampai Z'][request('sort', 'newest')] ?? 'tahun terbaru' }}.</p>
        @if ($activeFilters->isNotEmpty())
            <ul class="active-filters" aria-label="Filter aktif">
                @foreach ($activeFilters as $key => $value)
                    <li><a href="{{ route('repository.search', request()->except([$key, 'page'])) }}" aria-label="Hapus filter {{ $filterLabels[$key]($value) }}">{{ $filterLabels[$key]($value) }}<x-icon name="close" size="14" /></a></li>
                @endforeach
                <li><a class="active-filters-reset" href="{{ route('repository.search') }}">Hapus semua</a></li>
            </ul>
        @endif
    </header>
    <div class="search-layout">
        <aside class="search-filters" aria-label="Filter pencarian">
            <details class="filter-panel" open data-filter-panel>
                <summary><x-icon name="filter" size="18" /><span>Saring hasil</span><x-icon name="chevron-down" size="16" class="filter-chevron" /></summary>
                <form method="get" action="{{ route('repository.search') }}">
                    <div class="filter-field"><label for="q">Kata kunci</label><input id="q" name="q" value="{{ request('q') }}" maxlength="150" placeholder="Judul, penulis, DOI"></div>
                    <div class="filter-field"><label for="type">Jenis karya</label><select id="type" name="type"><option value="">Semua koleksi</option>@foreach (\App\Support\WorkType::TYPES as $key => $label)<option value="{{ $key }}" @selected(request('type') === $key)>{{ $label }}</option>@endforeach</select></div>
                    @include('partials.discovery-filters')
                    <div class="filter-actions"><button class="button full" type="submit">Terapkan</button><a class="reset-link" href="{{ route('repository.search') }}">Atur ulang</a></div>
                </form>
            </details>
        </aside>
        <section class="search-results" aria-label="Hasil pencarian">
            <div class="record-list" data-reveal-group>
                @forelse ($results as $item)
                    @include('partials.catalog-record')
                @empty
                    <div class="empty-state">
                        <h2>Tidak ada karya yang cocok</h2>
                        <p>Periksa ejaan kata kunci, atau hapus salah satu filter di atas untuk memperluas hasil.</p>
                        <a href="{{ route('repository.search') }}" class="arrow-link">Tampilkan seluruh koleksi</a>
                    </div>
                @endforelse
            </div>
            <div class="pagination-wrap">{{ $results->links() }}</div>
        </section>
    </div>
</div>
@endsection
