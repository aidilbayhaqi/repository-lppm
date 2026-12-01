@extends('layouts.repository')
@section('title', 'Ringkasan')
@section('content')
    <div class="page-heading">
        <div>
            <h1>Ringkasan repositori</h1>
            <p>{{ auth()->user()->isStaff() ? 'Seluruh karya di repositori.' : 'Karya yang Anda buat, Anda tulis, atau yang masuk antrean pemeriksaan Anda.' }}</p>
        </div>
        @can('create', \App\Models\Publikasi::class)<a class="button" href="{{ route('admin.works.create', 'publikasi') }}"><x-icon name="plus" size="18" />Tambah karya</a>@endcan
    </div>

    <dl class="dashboard-stats">
        @foreach ($stats as $label => $number)
            <div><dt>{{ $label === 'Jurnal' ? 'Artikel jurnal' : ($label === 'HKI' ? 'Kekayaan intelektual' : $label) }}</dt><dd data-count="{{ $number }}">{{ number_format($number, 0, ',', '.') }}</dd></div>
        @endforeach
    </dl>

    <div class="dashboard-grid">
        <section class="panel action-panel" aria-labelledby="actions-title">
            <div class="panel-heading"><div><h2 id="actions-title">Perlu tindakan</h2><p>Pekerjaan yang menunggu Anda saat ini.</p></div></div>
            <ul class="action-list">
                @foreach ($actions as $action)
                    <li @class(['is-clear' => $action['count'] === 0])>
                        <a href="{{ $action['url'] }}">
                            <span class="action-count">{{ number_format($action['count'], 0, ',', '.') }}</span>
                            <span class="action-text"><strong>{{ $action['label'] }}</strong><small>{{ $action['count'] === 0 ? 'Tidak ada yang menunggu.' : $action['detail'] }}</small></span>
                            <x-icon name="arrow-right" size="16" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
        <section class="panel repository-summary" aria-labelledby="status-title">
            <div class="panel-heading"><div><h2 id="status-title">Artikel menurut status</h2><p>Pilih status untuk membuka daftarnya.</p></div></div>
            <div class="status-list">
                @forelse ($counts as $status => $count)
                    <a href="{{ route('admin.works.index', ['type' => 'publikasi', 'status' => $status]) }}"><x-status :value="$status" /><strong>{{ $count }}</strong></a>
                @empty
                    <p class="muted">Belum ada artikel.</p>
                @endforelse
            </div>
        </section>
    </div>

    @include('partials.dashboard-charts')

    <section class="panel activity-panel" aria-labelledby="activity-title">
        <div class="panel-heading"><div><h2 id="activity-title">Baru diperbarui</h2><p>Enam artikel dengan perubahan terakhir.</p></div><a class="arrow-link" href="{{ route('admin.works.index', 'publikasi') }}">Semua artikel</a></div>
        <div class="table-wrap"><table class="activity-table"><thead><tr><th scope="col">Karya</th><th scope="col">Status</th><th scope="col">Diperbarui</th></tr></thead><tbody>
            @forelse ($recent as $work)
                <tr>
                    <td class="activity-work"><a class="table-title" href="{{ route('admin.works.show', ['publikasi', $work->id]) }}">{{ $work->judul }}</a><small>{{ $work->penulis->pluck('nama')->join(', ') ?: 'Penulis belum dicatat' }}</small></td>
                    <td class="activity-status"><x-status :value="$work->repository_status" /></td>
                    <td class="activity-date nowrap">{{ $work->updated_at->translatedFormat('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="empty-cell">Belum ada artikel. Mulai dengan Tambah karya.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>
@endsection
