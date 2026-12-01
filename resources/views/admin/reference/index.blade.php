@extends('layouts.repository')
@section('title', $definition['label'])
@section('content')
    <div class="page-heading">
        <div>
            <h1>{{ $definition['label'] }}</h1>
            <p>{{ number_format($records->total(), 0, ',', '.') }} data{{ request('review') === 'pending' ? ' menunggu tinjauan' : ' terdaftar' }}.@if ($reviewable && $pendingReview > 0 && request('review') !== 'pending') {{ $pendingReview }} di antaranya ditambahkan dari form karya dan belum ditinjau.@endif</p>
        </div>
        <a class="button" href="{{ route('admin.reference.create', $entity) }}"><x-icon name="plus" size="18" />Tambah data</a>
    </div>
    <section class="panel">
        <div class="reference-toolbar">
            <form class="toolbar" method="get">
                @if (request('review'))<input type="hidden" name="review" value="{{ request('review') }}">@endif
                <label class="sr-only" for="reference-q">Cari {{ strtolower($definition['label']) }}</label>
                <input id="reference-q" name="q" placeholder="Cari {{ strtolower($definition['label']) }}" value="{{ request('q') }}">
                <button class="button button-small button-secondary" type="submit">Cari</button>
            </form>
            @if ($reviewable)
                <nav class="segmented" aria-label="Saring status tinjauan">
                    <a href="{{ route('admin.reference.index', array_filter(['entity' => $entity, 'q' => request('q')])) }}" @if (request('review') !== 'pending') aria-current="page" @endif>Semua</a>
                    <a href="{{ route('admin.reference.index', array_filter(['entity' => $entity, 'q' => request('q'), 'review' => 'pending'])) }}" @if (request('review') === 'pending') aria-current="page" @endif>Perlu ditinjau ({{ $pendingReview }})</a>
                </nav>
            @endif
        </div>
        <div class="table-wrap" role="region" aria-label="Tabel {{ strtolower($definition['label']) }}" tabindex="0">
            <table>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Kode atau jenis</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr>
                            <td class="nowrap">{{ $record->id }}</td>
                            <td class="table-title">{{ $record->{$definition['title']} }}@if ($entity === 'dosen' && $record->nidn)<small>NIDN {{ $record->nidn }}</small>@endif</td>
                            <td>{{ $record->kode ?? ($record->jenis_penulis ?? ($record->kategori ?? '–')) }}</td>
                            <td>
                                @if ($reviewable && $record->needs_review)
                                    <span class="review-flag">Perlu ditinjau</span>
                                @else
                                    {{ $record->aktif === false ? 'Nonaktif' : 'Aktif' }}
                                @endif
                            </td>
                            <td>
                                <div class="row-actions">
                                    @if ($reviewable && $record->needs_review)
                                        <form method="post" action="{{ route('admin.reference.review', [$entity, $record->id]) }}">
                                            @csrf<input type="hidden" name="lock_version" value="{{ $record->lock_version }}">
                                            <button class="button button-small" type="submit">Setujui</button>
                                        </form>
                                    @endif
                                    <a class="text-button" href="{{ route('admin.reference.edit', [$entity, $record->id]) }}">Ubah</a>
                                    <form method="post" action="{{ route('admin.reference.destroy', [$entity, $record->id]) }}"
                                        data-confirm="Hapus data ini? Data yang masih dipakai karya tidak dapat dihapus; nonaktifkan saja.">
                                        @csrf @method('DELETE')<input type="hidden" name="lock_version" value="{{ $record->lock_version }}">
                                        <button class="text-button text-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-cell">{{ request('review') === 'pending' ? 'Tidak ada data yang menunggu tinjauan.' : 'Belum ada data. Tambahkan data referensi pertama.' }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $records->links() }}</div>
    </section>
@endsection
