@php($recordType = \App\Support\WorkType::key($item))
@php($recordUrl = route('repository.show', [$recordType, $item->id]))
@php($recordPeople = $item->{\App\Support\WorkType::authors($item)})
@php($recordYear = $item->{\App\Support\WorkType::year($recordType)})
<article class="record">
    <a class="record-cover" href="{{ $recordUrl }}" tabindex="-1" aria-hidden="true">
        @if ($item->cover)
            <img src="{{ route('works.cover.show', [$recordType, $item->id]) }}" alt="" width="72" height="96" loading="lazy" decoding="async">
        @else
            <span class="record-cover-blank"><x-icon :name="$recordType === 'publikasi' ? 'document' : ($recordType === 'buku' ? 'book' : 'shield')" size="22" /></span>
        @endif
    </a>
    <div class="record-body">
        <p class="record-kind">{{ ['publikasi' => 'Artikel jurnal', 'buku' => 'Buku', 'hki' => 'Kekayaan intelektual'][$recordType] }}@if ($recordYear), {{ $recordYear }}@endif</p>
        <h3 class="record-title"><a href="{{ $recordUrl }}">{{ $item->judul }}</a></h3>
        <p class="record-authors">
            @if ($recordPeople->isEmpty())
                Penulis belum dicatat
            @else
                {{ $recordPeople->take(6)->pluck('nama')->join(', ') }}{{ $recordPeople->count() > 6 ? ', dkk.' : '' }}
            @endif
        </p>
        <p class="record-source">
            @if ($recordType === 'publikasi')
                <cite>{{ $item->journal_name ?? 'Jurnal belum dicatat' }}</cite>@if ($item->volume), Vol. {{ $item->volume }}@endif @if ($item->nomor) No. {{ $item->nomor }}@endif
            @elseif ($recordType === 'buku')
                {{ $item->penerbit?->nama ?? 'Penerbit belum dicatat' }}@if ($item->isbn), ISBN {{ $item->isbn }}@endif
            @else
                {{ $item->jenis }}
            @endif
        </p>
        @if (($recordType === 'publikasi' && ($item->sinta_rank || $item->scopus_indexed)) || $item->has_public_document)
            <div class="record-tags">
                @if ($recordType === 'publikasi' && $item->sinta_rank)
                    <span class="record-tag record-tag--sinta">SINTA {{ $item->sinta_rank }}</span>
                @endif
                @if ($recordType === 'publikasi' && $item->scopus_indexed)
                    <span class="record-tag record-tag--scopus">Scopus{{ $item->scopus_quartile ? ' '.$item->scopus_quartile : '' }}</span>
                @endif
                @if ($item->has_public_document)
                    <span class="record-tag record-tag--pdf">PDF tersedia</span>
                @endif
            </div>
        @endif
    </div>
</article>
