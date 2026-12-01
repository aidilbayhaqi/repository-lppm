@extends('layouts.repository')
@section('title', 'Repositori akademik')
@section('content')
@php($sintaTotal = array_sum($indexing['sinta']))

{{-- Hero: library photo as background, search first. --}}
<section class="hero" style="--hero-image: url('{{ asset('images/library.webp') }}')">
    <div class="container hero-inner">
        <p class="hero-kicker">LPPM Universitas Mitra Bangsa</p>
        <h1>Repositori Akademik Universitas Mitra Bangsa</h1>
        <p class="hero-lede">Temukan artikel jurnal, buku, dan kekayaan intelektual karya dosen dan mahasiswa UMIBA, lengkap dengan metadata yang siap dikutip.</p>
        <form class="catalog-search" action="{{ route('repository.search') }}" method="get" role="search">
            <fieldset class="catalog-search-scope">
                <legend class="sr-only">Cari di koleksi</legend>
                @foreach (['' => 'Semua koleksi', 'publikasi' => 'Jurnal', 'buku' => 'Buku', 'hki' => 'HKI'] as $value => $label)
                    <label><input type="radio" name="type" value="{{ $value }}" @checked($value === '')><span>{{ $label }}</span></label>
                @endforeach
            </fieldset>
            <div class="catalog-search-field">
                <label class="sr-only" for="home-q">Kata kunci</label>
                <x-icon name="search" size="20" />
                <input id="home-q" name="q" maxlength="150" placeholder="Judul, nama penulis, DOI, atau ISSN" autocomplete="off">
                <button class="button" type="submit">Cari karya</button>
            </div>
        </form>
        <p class="hero-hint">Coba: <a href="{{ route('repository.search', ['type' => 'publikasi', 'sinta_rank' => 2]) }}">Jurnal SINTA 2</a><a href="{{ route('repository.search', ['type' => 'publikasi', 'scopus_indexed' => 1]) }}">Terindeks Scopus</a><a href="{{ route('repository.search', ['type' => 'publikasi', 'year' => now()->year]) }}">Terbitan {{ now()->year }}</a></p>
    </div>
    <div class="container">
        <dl class="hero-stats" aria-label="Koleksi publik">
            <div><dt>Artikel jurnal</dt><dd data-count="{{ $stats['Jurnal'] }}">{{ number_format($stats['Jurnal'], 0, ',', '.') }}</dd></div>
            <div><dt>Buku</dt><dd data-count="{{ $stats['Buku'] }}">{{ number_format($stats['Buku'], 0, ',', '.') }}</dd></div>
            <div><dt>Kekayaan intelektual</dt><dd data-count="{{ $stats['HKI'] }}">{{ number_format($stats['HKI'], 0, ',', '.') }}</dd></div>
            <div><dt>Dosen penulis</dt><dd data-count="{{ $stats['Dosen'] }}">{{ number_format($stats['Dosen'], 0, ',', '.') }}</dd></div>
            <div><dt>Terindeks SINTA</dt><dd data-count="{{ $sintaTotal }}">{{ number_format($sintaTotal, 0, ',', '.') }}</dd></div>
            <div><dt>Terindeks Scopus</dt><dd data-count="{{ $indexing['scopus'] }}">{{ number_format($indexing['scopus'], 0, ',', '.') }}</dd></div>
        </dl>
    </div>
</section>

{{-- Latest works --}}
<section class="band" aria-labelledby="latest-title">
    <div class="container">
        <header class="band-head" data-reveal>
            <div>
                <h2 id="latest-title">Baru diterbitkan</h2>
                <p>Karya terbaru yang sudah diverifikasi dan dibuka untuk publik.</p>
            </div>
            <a class="button button-secondary" href="{{ route('repository.search') }}">Lihat semua karya</a>
        </header>
        <div class="work-grid" data-reveal-group>
            @forelse ($latest as $item)
                @include('partials.work-card')
            @empty
                <div class="empty-state">
                    <h3>Belum ada karya yang diterbitkan</h3>
                    <p>Karya yang sudah diverifikasi dan dibuka untuk publik akan muncul di sini.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Browse --}}
<section class="band band--tint" aria-labelledby="browse-title">
    <div class="container">
        <header class="band-head" data-reveal>
            <div>
                <h2 id="browse-title">Telusuri koleksi</h2>
                <p>Mulai dari jenis karya, peringkat jurnal, atau nama dosen.</p>
            </div>
        </header>
        <div class="browse-grid" data-reveal-group>
            <nav class="browse-card" aria-labelledby="browse-type">
                <span class="browse-icon"><x-icon name="layers" size="22" /></span>
                <h3 id="browse-type">Jenis karya</h3>
                <ul>
                    <li><a href="{{ route('repository.search', ['type' => 'publikasi']) }}">Artikel jurnal dan prosiding</a><span>{{ number_format($stats['Jurnal'], 0, ',', '.') }}</span></li>
                    <li><a href="{{ route('repository.search', ['type' => 'buku']) }}">Buku ajar dan monograf</a><span>{{ number_format($stats['Buku'], 0, ',', '.') }}</span></li>
                    <li><a href="{{ route('repository.search', ['type' => 'hki']) }}">Hak cipta dan paten</a><span>{{ number_format($stats['HKI'], 0, ',', '.') }}</span></li>
                </ul>
            </nav>
            <nav class="browse-card" aria-labelledby="browse-sinta">
                <span class="browse-icon"><x-icon name="shield" size="22" /></span>
                <h3 id="browse-sinta">Peringkat SINTA</h3>
                <ul class="browse-ranks">
                    @foreach (range(1, 6) as $rank)
                        <li><a href="{{ route('repository.search', ['type' => 'publikasi', 'sinta_rank' => $rank]) }}">SINTA {{ $rank }}</a><span>{{ number_format($indexing['sinta'][$rank] ?? 0, 0, ',', '.') }}</span></li>
                    @endforeach
                </ul>
            </nav>
            <nav class="browse-card" aria-labelledby="browse-people">
                <span class="browse-icon"><x-icon name="users" size="22" /></span>
                <h3 id="browse-people">Penulis dan sumber</h3>
                <ul>
                    <li><a href="{{ route('repository.lecturers') }}">Direktori dosen UMIBA</a><span>{{ number_format($stats['Dosen'], 0, ',', '.') }}</span></li>
                    <li><a href="{{ route('repository.search', ['type' => 'publikasi', 'scopus_indexed' => 1]) }}">Artikel terindeks Scopus</a><span>{{ number_format($indexing['scopus'], 0, ',', '.') }}</span></li>
                    <li><a href="{{ route('repository.search', ['sort' => 'title']) }}">Semua karya, urut judul</a></li>
                </ul>
            </nav>
        </div>
    </div>
</section>

{{-- Submission guide over the research photo --}}
<section class="band band--photo" id="panduan" aria-labelledby="guide-title" style="--band-image: url('{{ asset('images/research.webp') }}')">
    <div class="container guide-layout">
        <div class="guide-intro" data-reveal>
            <h2 id="guide-title">Mengajukan karya ke repositori</h2>
            <p>Dosen, mahasiswa, dan peneliti mitra yang memiliki akun dapat mengajukan karya dari ruang kerja. Karya tampil di sini setelah diperiksa verifikator dan diterbitkan pengelola LPPM.</p>
            @auth
                <a class="button button-light" href="{{ route('admin.works.create', 'publikasi') }}">Tambah karya</a>
            @else
                <a class="button button-light" href="{{ route('login') }}">Masuk ke ruang kerja</a>
            @endauth
        </div>
        <ol class="guide-steps" data-reveal-group>
            <li><strong>Lengkapi data karya</strong><span>Judul, penulis, dan tahun. Pilih penulis dari direktori atau tambahkan yang baru dengan NIDN.</span></li>
            <li><strong>Isi identitas terbitan</strong><span>Jurnal atau penerbit, DOI, ISBN/ISSN, serta peringkat SINTA dan Scopus bila ada.</span></li>
            <li><strong>Unggah PDF dan atur aksesnya</strong><span>Tentukan apakah dokumen boleh diunduh publik, lalu simpan sebagai draf.</span></li>
            <li><strong>Ajukan verifikasi</strong><span>Verifikator memeriksa kelengkapan. Bila perlu revisi, catatannya tampil di halaman karya.</span></li>
        </ol>
    </div>
</section>

{{-- FAQ --}}
<section class="band" aria-labelledby="faq-title">
    <div class="container faq-layout">
        <header class="band-head band-head--stacked" data-reveal>
            <h2 id="faq-title">Pertanyaan umum</h2>
            <p>Belum menemukan jawabannya? Hubungi LPPM Universitas Mitra Bangsa.</p>
        </header>
        <div class="faq" data-reveal>
            <details><summary>Mengapa sebagian karya tidak memiliki PDF?</summary><p>Akses metadata dan dokumen diatur terpisah. PDF hanya dapat diunduh bila penulis dan pengelola membukanya untuk publik dan file telah lolos pemeriksaan keamanan.</p></details>
            <details><summary>Bagaimana mencari karya dari program studi tertentu?</summary><p>Buka Jelajahi karya, lalu pilih fakultas atau program studi pada panel filter. Afiliasi mengikuti data dosen yang tercatat pada daftar penulis.</p></details>
            <details><summary>Data peringkat SINTA atau Scopus berasal dari mana?</summary><p>Peringkat dicatat oleh pengaju dan diperiksa verifikator saat pengajuan. Tautan sumber pengindeksan ditampilkan pada halaman karya bila tersedia.</p></details>
            <details><summary>Saya belum punya akun. Bagaimana mendaftar?</summary><p>Hubungi LPPM UMIBA. Bila pendaftaran mandiri dibuka, akun baru aktif setelah disetujui admin.</p></details>
        </div>
    </div>
</section>
@endsection
