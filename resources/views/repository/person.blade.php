@extends('layouts.repository')
@section('title', $name)
@section('content')
@include('partials.page-hero', [
    'title' => $name,
    'lede' => $subtitle.'. '.number_format($results->total(), 0, ',', '.').' karya dapat diakses publik.',
    'crumb' => ['url' => route('repository.search'), 'label' => 'Jelajahi karya'],
])
<div class="container record-page">
    <div class="results-panel">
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
</div>
@endsection
