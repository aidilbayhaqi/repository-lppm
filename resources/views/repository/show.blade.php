@extends('layouts.repository')
@section('title', $work->judul)
@section('content')
@php($people = $work->{\App\Support\WorkType::authors($work)})
@php($year = $work->{\App\Support\WorkType::year($type)})
@php($kind = ['publikasi' => 'Artikel jurnal', 'buku' => 'Buku', 'hki' => 'Kekayaan intelektual'][$type])
@php($citationAuthors = $people->pluck('nama')->join(', ', ', & '))
@php($citation = trim(
    ($citationAuthors ?: 'Anonim').' ('.($year ?? 't.t.').'). '.$work->judul.'. '
    .match ($type) {
        'publikasi' => ($work->journal_name ? $work->journal_name.($work->volume ? ', '.$work->volume.($work->nomor ? '('.$work->nomor.')' : '') : '').($work->halaman ? ', '.$work->halaman : '').'. ' : ''),
        'buku' => ($work->penerbit?->nama ? $work->penerbit->nama.'. ' : ''),
        default => ($work->jenis ? $work->jenis.($work->nomor_pencatatan ? ' No. '.$work->nomor_pencatatan : '').'. ' : ''),
    }
    .($work->doi ? 'https://doi.org/'.$work->doi : '')
))
<div class="container record-page">
    <nav class="crumbs" aria-label="Lokasi halaman">
        <a href="{{ route('repository.search') }}">Jelajahi karya</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('repository.search', ['type' => $type]) }}">{{ \App\Support\WorkType::TYPES[$type] }}</a>
    </nav>

    <header class="record-page-head">
        <p class="record-kind">{{ $kind }}@if ($year), {{ $year }}@endif</p>
        <h1 class="work-title">{{ $work->judul }}</h1>
        <p class="record-page-authors">
            @forelse ($people as $author)
                <a href="{{ route('repository.author', $author) }}">{{ $author->nama }}</a>@if (! $loop->last), @endif
            @empty
                Penulis belum dicatat
            @endforelse
        </p>
        @if ($type === 'publikasi' && ($work->sinta_rank || $work->scopus_indexed))
            <div class="record-tags">
                @if ($work->sinta_rank)<span class="record-tag record-tag--sinta">SINTA {{ $work->sinta_rank }}</span>@endif
                @if ($work->scopus_indexed)<span class="record-tag record-tag--scopus">Scopus{{ $work->scopus_quartile ? ' '.$work->scopus_quartile : '' }}</span>@endif
            </div>
        @endif
    </header>

    <div class="record-page-grid">
        <article class="record-page-main">
            @if ($type === 'publikasi')
                <section aria-labelledby="abstract-title">
                    <h2 id="abstract-title">Abstrak</h2>
                    <p class="abstract">{{ $work->abstrak ?: 'Abstrak belum dicatat untuk karya ini.' }}</p>
                </section>
            @elseif ($work->cover)
                <figure class="record-page-cover">
                    <img src="{{ route('works.cover.show', [$type, $work->id]) }}" alt="Sampul {{ $work->judul }}" width="320" height="440" loading="lazy">
                </figure>
            @endif

            <section aria-labelledby="documents-title">
                <h2 id="documents-title">Dokumen</h2>
                @forelse ($documents as $document)
                    <a class="document-row" href="{{ route('documents.download', $document) }}">
                        <span class="document-row-icon" aria-hidden="true">PDF</span>
                        <span class="document-row-text">
                            <strong>{{ $document->nama_file_asli ?? $document->nama_file }}</strong>
                            <small>{{ \App\Support\DocumentTypes::label($document->jenis_dokumen) }}, {{ number_format(($document->ukuran_file ?? 0) / 1024, 0, ',', '.') }} KB</small>
                        </span>
                        <span class="document-row-action">Unduh</span>
                    </a>
                @empty
                    <p class="muted">Belum ada dokumen yang dibuka untuk publik. Hubungi penulis atau LPPM untuk akses dokumen.</p>
                @endforelse
            </section>

            @if ($type === 'publikasi' && $work->pengindeks->isNotEmpty())
                <section aria-labelledby="indexing-title">
                    <h2 id="indexing-title">Pengindeksan</h2>
                    <ul class="plain-list">
                        @foreach ($work->pengindeks as $index)
                            <li>
                                @if ($index->pivot->tautan_sumber && preg_match('~^https?://~i', $index->pivot->tautan_sumber))
                                    <a href="{{ $index->pivot->tautan_sumber }}" rel="noopener noreferrer" target="_blank">{{ $index->nama }}</a>
                                @else
                                    {{ $index->nama }}
                                @endif
                            </li>
                        @endforeach
                    </ul>
                    @if ($work->indexing_source && preg_match('~^https?://~i', $work->indexing_source))
                        <p class="helper"><a href="{{ $work->indexing_source }}" rel="noopener noreferrer" target="_blank">Lihat sumber data peringkat</a>@if ($work->indexing_year), data tahun {{ $work->indexing_year }}@endif.</p>
                    @endif
                </section>
            @endif

            @if ($type === 'publikasi' && $work->sitasi->isNotEmpty())
                <section aria-labelledby="citations-title">
                    <h2 id="citations-title">Jumlah sitasi</h2>
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th scope="col">Tahun</th><th scope="col">Sumber</th><th scope="col">Cakupan</th><th scope="col" class="num">Sitasi</th></tr></thead>
                            <tbody>
                                @foreach ($work->sitasi->sortByDesc('tahun') as $citationRow)
                                    <tr><td>{{ $citationRow->tahun }}</td><td>{{ ['google_scholar' => 'Google Scholar', 'scopus' => 'Scopus', 'sinta' => 'SINTA', 'lainnya' => 'Lainnya'][$citationRow->sumber] ?? $citationRow->sumber }}</td><td>{{ ucfirst($citationRow->cakupan) }}</td><td class="num">{{ number_format($citationRow->jumlah_sitasi, 0, ',', '.') }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="helper">Angka tiap sumber ditampilkan terpisah dan tidak dijumlahkan, karena satu sitasi bisa tercatat di lebih dari satu basis data.</p>
                </section>
            @endif
        </article>

        <aside class="record-page-side">
            <section class="cite-box" aria-labelledby="cite-title">
                <h2 id="cite-title">Kutip karya ini</h2>
                <p class="cite-text" id="citation-text">{{ $citation }}</p>
                <button class="button button-secondary button-small" type="button" data-copy-target="citation-text" data-copied-label="Tersalin">Salin kutipan</button>
                <p class="helper">Format mendekati APA 7. Periksa kembali sebelum dipakai di daftar pustaka.</p>
            </section>

            <section aria-labelledby="meta-title">
                <h2 id="meta-title">Rincian</h2>
                <dl class="meta-list">
                    <div><dt>Jenis</dt><dd>{{ $type === 'publikasi' ? (\App\Support\JournalMetadata::TYPES[$work->publication_type] ?? $kind) : $kind }}</dd></div>
                    <div><dt>Tahun</dt><dd>{{ $year ?? 'Belum dicatat' }}</dd></div>
                    @if ($type === 'publikasi')
                        <div><dt>Jurnal</dt><dd>@if ($work->jurnal && ! $work->jurnal->needs_review)<a href="{{ route('repository.journal', $work->jurnal) }}">{{ $work->jurnal->nama_jurnal }}</a>@else{{ $work->journal_name ?? 'Belum dicatat' }}@endif</dd></div>
                        @if ($work->volume || $work->nomor || $work->halaman)
                            <div><dt>Volume, nomor, halaman</dt><dd>{{ collect([$work->volume ? 'Vol. '.$work->volume : null, $work->nomor ? 'No. '.$work->nomor : null, $work->halaman ? 'hlm. '.$work->halaman : null])->filter()->join(', ') }}</dd></div>
                        @endif
                        @if ($work->doi)
                            <div><dt>DOI</dt><dd><a href="https://doi.org/{{ $work->doi }}" rel="noopener noreferrer" target="_blank">{{ $work->doi }}</a></dd></div>
                        @endif
                        @foreach (['issn_cetak' => 'ISSN cetak', 'issn_elektronik' => 'ISSN elektronik', 'isbn' => 'ISBN prosiding'] as $field => $label)
                            @if ($work->$field)<div><dt>{{ $label }}</dt><dd>{{ $work->$field }}</dd></div>@endif
                        @endforeach
                        <div><dt>SINTA</dt><dd>{{ $work->sinta_rank ? 'Peringkat '.$work->sinta_rank : 'Tidak dicatat' }}</dd></div>
                        <div><dt>Scopus</dt><dd>{{ $work->scopus_indexed ? ($work->scopus_quartile ? 'Terindeks, kuartil '.$work->scopus_quartile : 'Terindeks') : 'Tidak dicatat' }}</dd></div>
                    @elseif ($type === 'buku')
                        <div><dt>Penerbit</dt><dd>{{ $work->penerbit?->nama ?? 'Belum dicatat' }}</dd></div>
                        <div><dt>ISBN</dt><dd>{{ $work->isbn ?? 'Belum dicatat' }}</dd></div>
                        @if ($work->kategori)<div><dt>Kategori</dt><dd>{{ $work->kategori }}</dd></div>@endif
                        @if ($work->jumlah_halaman)<div><dt>Jumlah halaman</dt><dd>{{ number_format($work->jumlah_halaman, 0, ',', '.') }}</dd></div>@endif
                    @else
                        <div><dt>Jenis HKI</dt><dd>{{ $work->jenis }}</dd></div>
                        <div><dt>Nomor pencatatan</dt><dd>{{ $work->nomor_pencatatan ?? 'Belum dicatat' }}</dd></div>
                        <div><dt>Tanggal pencatatan</dt><dd>{{ $work->tanggal_pencatatan?->translatedFormat('d F Y') ?? 'Belum dicatat' }}</dd></div>
                    @endif
                </dl>
                @if ($work->tautan_eksternal && preg_match('~^https?://~i', $work->tautan_eksternal))
                    <a class="button full" href="{{ $work->tautan_eksternal }}" rel="noopener noreferrer" target="_blank">Buka di situs penerbit</a>
                @endif
            </section>
        </aside>
    </div>
</div>
@endsection
