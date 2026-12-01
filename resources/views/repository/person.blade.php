@extends('layouts.repository')
@section('title', $name)
@section('content')
<div class="container record-page">
    <nav class="crumbs" aria-label="Lokasi halaman">
        <a href="{{ route('repository.search') }}">Jelajahi karya</a>
    </nav>
    <header class="person-head">
        <h1>{{ $name }}</h1>
        <p>{{ $subtitle }}</p>
        <p class="person-count">{{ number_format($results->total(), 0, ',', '.') }} karya dapat diakses publik</p>
    </header>
    <div class="record-list" data-reveal-group>
        @forelse ($results as $item)
            @include('partials.catalog-record')
        @empty
            <div class="empty-state">
                <h2>Belum ada karya publik</h2>
                <p>Karya yang sudah diterbitkan dan dibuka untuk publik akan muncul di sini.</p>
            </div>
        @endforelse
    </div>
    <div class="pagination-wrap">{{ $results->links() }}</div>
</div>
@endsection
