@php($cardType = \App\Support\WorkType::key($item))
@php($cardUrl = route('repository.show', [$cardType, $item->id]))
@php($cardPeople = $item->{\App\Support\WorkType::authors($item)})
@php($cardYear = $item->{\App\Support\WorkType::year($cardType)})
@php($cardKind = ['publikasi' => 'Artikel jurnal', 'buku' => 'Buku', 'hki' => 'Kekayaan intelektual'][$cardType])
<article class="work-card" data-type="{{ $cardType }}">
    <a class="work-card-cover" href="{{ $cardUrl }}" tabindex="-1" aria-hidden="true">
        @if ($item->cover)
            <img src="{{ route('works.cover.show', [$cardType, $item->id]) }}" alt="" width="480" height="300" loading="lazy" decoding="async">
        @else
            <span class="work-card-art">
                <x-icon :name="$cardType === 'publikasi' ? 'document' : ($cardType === 'buku' ? 'book' : 'shield')" size="30" />
                <span>{{ $cardType === 'publikasi' ? ($item->journal_name ?? $cardKind) : ($cardType === 'buku' ? ($item->penerbit?->nama ?? $cardKind) : ($item->jenis ?? $cardKind)) }}</span>
            </span>
        @endif
        <span class="work-card-kind">{{ $cardKind }}</span>
    </a>
    <div class="work-card-body">
        <p class="work-card-meta">{{ $cardYear ?? 'Tanpa tahun' }}@if ($cardPeople->isNotEmpty()) <span aria-hidden="true">&bull;</span> {{ $cardPeople->count() }} penulis @endif</p>
        <h3 class="work-card-title"><a href="{{ $cardUrl }}">{{ $item->judul }}</a></h3>
        <p class="work-card-authors">{{ $cardPeople->take(3)->pluck('nama')->join(', ') ?: 'Penulis belum dicatat' }}{{ $cardPeople->count() > 3 ? ', dkk.' : '' }}</p>
        @if (($cardType === 'publikasi' && ($item->sinta_rank || $item->scopus_indexed)) || $item->has_public_document)
            <div class="record-tags">
                @if ($cardType === 'publikasi' && $item->sinta_rank)<span class="record-tag record-tag--sinta">SINTA {{ $item->sinta_rank }}</span>@endif
                @if ($cardType === 'publikasi' && $item->scopus_indexed)<span class="record-tag record-tag--scopus">Scopus{{ $item->scopus_quartile ? ' '.$item->scopus_quartile : '' }}</span>@endif
                @if ($item->has_public_document)<span class="record-tag record-tag--pdf">PDF tersedia</span>@endif
            </div>
        @endif
    </div>
</article>
