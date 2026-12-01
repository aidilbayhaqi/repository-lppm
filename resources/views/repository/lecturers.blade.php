@extends('layouts.repository')
@section('title', 'Direktori dosen')
@section('content')
@include('partials.page-hero', [
    'title' => 'Direktori dosen',
    'lede' => 'Dosen Universitas Mitra Bangsa yang tercatat sebagai penulis di repositori. Pilih nama untuk melihat karyanya.',
    'image' => 'images/research.webp',
])
<div class="container record-page">
    <form class="directory-search" method="get" role="search">
        <label for="q">Cari nama dosen</label>
        <div class="directory-search-row">
            <input id="q" name="q" value="{{ request('q') }}" maxlength="150" placeholder="Contoh: Siti">
            <button class="button" type="submit">Cari</button>
        </div>
    </form>
    <p class="person-count">{{ number_format($lecturers->total(), 0, ',', '.') }} dosen{{ request('q') ? ' cocok dengan “'.request('q').'”' : '' }}</p>
    <div class="results-panel"><ul class="directory-list" data-reveal-group>
        @forelse ($lecturers as $lecturer)
            <li>
                <a href="{{ route('repository.lecturer', $lecturer) }}">
                    <span class="directory-initial" aria-hidden="true">{{ mb_substr($lecturer->nama, 0, 1) }}</span>
                    <span class="directory-name">{{ $lecturer->nama }}@if ($lecturer->gelar), {{ $lecturer->gelar }}@endif</span>
                    <span class="directory-unit">{{ $lecturer->programStudi?->nama ?? 'Program studi belum dicatat' }}</span>
                </a>
            </li>
        @empty
            <li class="empty-state"><h2>Tidak ada dosen dengan nama tersebut</h2><p>Periksa ejaan atau cari dengan sebagian nama.</p></li>
        @endforelse
    </ul>
    <div class="pagination-wrap">{{ $lecturers->links() }}</div></div>
</div>
@endsection
