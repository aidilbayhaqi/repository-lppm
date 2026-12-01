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
<div class="detail-page">
    <div class="container">
        <a class="back-link" href="{{ route('repository.search', ['type' => $type]) }}"><x-icon name="arrow-right" size="16" class="back-link-icon" />Kembali ke koleksi {{ strtolower(\App\Support\WorkType::TYPES[$type]) }}</a>
        <div class="detail-layout">
            <article class="detail-main">
                <p class="detail-kind"><span class="detail-kind-badge">{{ $kind }}</span>@if ($year)<span>{{ $year }}</span>@endif</p>
                <h1 class="work-title">{{ $work->judul }}</h1>

                <div class="author-chips" aria-label="Penulis">
                    @forelse ($people as $author)
                        <a href="{{ route('repository.author', $author) }}"><span aria-hidden="true">{{ mb_substr($author->nama, 0, 1) }}</span>{{ $author->nama }}</a>
                    @empty
                        <span class="muted">Penulis belum dicatat</span>
                    @endforelse
                </div>

                @if ($type === 'publikasi' && ($work->sinta_rank || $work->scopus_indexed))
                    <div class="record-tags">
                        @if ($work->sinta_rank)<span class="record-tag record-tag--sinta">SINTA {{ $work->sinta_rank }}</span>@endif
                        @if ($work->scopus_indexed)<span class="record-tag record-tag--scopus">Scopus{{ $work->scopus_quartile ? ' '.$work->scopus_quartile : '' }}</span>@endif
                        @if ($documents->isNotEmpty())<span class="record-tag record-tag--pdf">PDF tersedia</span>@endif
                    </div>
                @endif

                <figure class="detail-cover">
                    @if ($work->cover)
                        <img src="{{ route('works.cover.show', [$type, $work->id]) }}" alt="Sampul {{ $work->judul }}" width="1000" height="600" loading="lazy">
                    @else
                        <span class="detail-cover-art">
                            <x-icon :name="$type === 'publikasi' ? 'document' : ($type === 'buku' ? 'book' : 'shield')" size="40" />
                            <span>{{ $type === 'publikasi' ? ($work->journal_name ?? $kind) : ($type === 'buku' ? ($work->penerbit?->nama ?? $kind) : ($work->jenis ?? $kind)) }}</span>
                        </span>
                    @endif
                </figure>

                @if ($type === 'publikasi')
                    <section class="detail-section" aria-labelledby="journal-title">
                        <h2 id="journal-title">Identitas terbitan</h2>
                        <dl class="info-grid">
                            <div><dt>Jenis karya</dt><dd>{{ \App\Support\JournalMetadata::TYPES[$work->publication_type] ?? 'Belum dicatat' }}</dd></div>
                            <div><dt>Jurnal atau prosiding</dt><dd>{{ $work->journal_name ?? 'Belum dicatat' }}</dd></div>
                            <div><dt>Peringkat SINTA</dt><dd>{{ $work->sinta_rank ? 'SINTA '.$work->sinta_rank : 'Tidak dicatat' }}</dd></div>
                            <div><dt>Scopus</dt><dd>{{ $work->scopus_indexed ? ($work->scopus_quartile ? 'Terindeks, kuartil '.$work->scopus_quartile : 'Terindeks') : 'Tidak dicatat' }}</dd></div>
                            @if ($work->indexing_year)<div><dt>Tahun data indeks</dt><dd>{{ $work->indexing_year }}</dd></div>@endif
                            @foreach (['issn_cetak' => 'ISSN cetak', 'issn_elektronik' => 'ISSN elektronik', 'isbn' => 'ISBN prosiding'] as $field => $label)
                                @if ($work->$field)<div><dt>{{ $label }}</dt><dd>{{ $work->$field }}</dd></div>@endif
                            @endforeach
                        </dl>
                        @if ($work->indexing_source && preg_match('~^https?://~i', $work->indexing_source))
                            <a class="arrow-link" href="{{ $work->indexing_source }}" target="_blank" rel="noopener noreferrer">Lihat sumber data pengindeksan <x-icon name="arrow-up-right" size="16" /></a>
                        @endif
                    </section>

                    <section class="detail-section" aria-labelledby="abstract-title">
                        <h2 id="abstract-title">Abstrak</h2>
                        <p class="abstract">{{ $work->abstrak ?: 'Abstrak belum dicatat untuk karya ini.' }}</p>
                    </section>

                    @if ($work->pengindeks->isNotEmpty())
                        <section class="detail-section" aria-labelledby="indexing-title">
                            <h2 id="indexing-title">Pengindeksan</h2>
                            <div class="chip-row">
                                @foreach ($work->pengindeks as $index)
                                    @if ($index->pivot->tautan_sumber && preg_match('~^https?://~i', $index->pivot->tautan_sumber))
                                        <a class="chip" href="{{ $index->pivot->tautan_sumber }}" rel="noopener noreferrer" target="_blank">{{ $index->nama }}</a>
                                    @else
                                        <span class="chip">{{ $index->nama }}</span>
                                    @endif
                                @endforeach
                            </div>
                        </section>
                    @endif

                    @if ($work->sitasi->isNotEmpty())
                        <section class="detail-section" aria-labelledby="citations-title">
                            <h2 id="citations-title">Catatan sitasi</h2>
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
                @endif

                <section class="detail-section" aria-labelledby="documents-title">
                    <h2 id="documents-title">Dokumen tersedia</h2>
                    @forelse ($documents as $document)
                        <a class="document-row" href="{{ route('documents.download', $document) }}">
                            <span class="document-row-icon" aria-hidden="true">PDF</span>
                            <span class="document-row-text">
                                <strong>{{ $document->nama_file_asli ?? $document->nama_file }}</strong>
                                <small>{{ \App\Support\DocumentTypes::label($document->jenis_dokumen) }}, {{ number_format(($document->ukuran_file ?? 0) / 1024, 0, ',', '.') }} KB</small>
                            </span>
                            <span class="document-row-action"><x-icon name="arrow-right" size="16" class="download-icon" />Unduh</span>
                        </a>
                    @empty
                        <p class="detail-empty">Metadata karya tersedia, tetapi belum ada dokumen yang dibuka untuk publik. Hubungi penulis atau LPPM untuk akses dokumen.</p>
                    @endforelse
                </section>
            </article>

            <aside class="metadata-panel">
                <section aria-labelledby="meta-title">
                    <h2 id="meta-title">Informasi karya</h2>
                    <dl class="meta-list">
                        <div><dt>Jenis</dt><dd>{{ $kind }}</dd></div>
                        <div><dt>Tahun</dt><dd>{{ $year ?? 'Belum dicatat' }}</dd></div>
                        @if ($type === 'publikasi')
                            <div><dt>Jurnal</dt><dd>@if ($work->jurnal && ! $work->jurnal->needs_review)<a href="{{ route('repository.journal', $work->jurnal) }}">{{ $work->jurnal->nama_jurnal }}</a>@else{{ $work->journal_name ?? 'Belum dicatat' }}@endif</dd></div>
                            <div><dt>Volume / nomor</dt><dd>{{ $work->volume ?? '–' }} / {{ $work->nomor ?? '–' }}</dd></div>
                            <div><dt>Halaman</dt><dd>{{ $work->halaman ?? '–' }}</dd></div>
                            <div><dt>DOI</dt><dd>@if ($work->doi)<a href="https://doi.org/{{ $work->doi }}" rel="noopener noreferrer" target="_blank">{{ $work->doi }}</a>@else – @endif</dd></div>
                        @elseif ($type === 'buku')
                            <div><dt>Penerbit</dt><dd>{{ $work->penerbit?->nama ?? 'Belum dicatat' }}</dd></div>
                            <div><dt>ISBN</dt><dd>{{ $work->isbn ?? 'Belum dicatat' }}</dd></div>
                            @if ($work->kategori)<div><dt>Kategori</dt><dd>{{ $work->kategori }}</dd></div>@endif
                            @if ($work->jumlah_halaman)<div><dt>Halaman</dt><dd>{{ number_format($work->jumlah_halaman, 0, ',', '.') }}</dd></div>@endif
                        @else
                            <div><dt>Jenis HKI</dt><dd>{{ $work->jenis }}</dd></div>
                            <div><dt>No. pencatatan</dt><dd>{{ $work->nomor_pencatatan ?? 'Belum dicatat' }}</dd></div>
                            <div><dt>Tgl. pencatatan</dt><dd>{{ $work->tanggal_pencatatan?->translatedFormat('d F Y') ?? 'Belum dicatat' }}</dd></div>
                        @endif
                    </dl>
                    @if ($work->tautan_eksternal && preg_match('~^https?://~i', $work->tautan_eksternal))
                        <a class="button full" href="{{ $work->tautan_eksternal }}" rel="noopener noreferrer" target="_blank">Buka sumber asli <x-icon name="arrow-up-right" size="16" /></a>
                    @endif
                </section>
                <section class="cite-box" aria-labelledby="cite-title">
                    <h2 id="cite-title">Kutip karya ini</h2>
                    <p class="cite-text" id="citation-text">{{ $citation }}</p>
                    <button class="button button-secondary button-small full" type="button" data-copy-target="citation-text" data-copied-label="Kutipan tersalin">Salin kutipan</button>
                    <p class="helper">Format mendekati APA 7. Periksa kembali sebelum dipakai di daftar pustaka.</p>
                </section>
            </aside>
        </div>
    </div>
</div>
@endsection
