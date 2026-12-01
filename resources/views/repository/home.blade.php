@extends('layouts.repository')
@section('title', 'Repositori akademik')
@section('content')
@php($sintaTotal = array_sum($indexing['sinta']))
<section class="home-intro">
    <div class="container home-intro-grid">
        <div class="home-intro-main">
            <h1>Repositori Akademik Universitas Mitra Bangsa</h1>
            <p class="home-lede">Cari artikel jurnal, buku, dan kekayaan intelektual karya dosen dan mahasiswa UMIBA. Setiap karya memuat metadata yang dapat dikutip; dokumen PDF tersedia sesuai izin penulis.</p>
            <form class="catalog-search" action="{{ route('repository.search') }}" method="get" role="search">
                <fieldset class="catalog-search-scope">
                    <legend class="sr-only">Cari di koleksi</legend>
                    @foreach (['' => 'Semua', 'publikasi' => 'Jurnal', 'buku' => 'Buku', 'hki' => 'HKI'] as $value => $label)
                        <label><input type="radio" name="type" value="{{ $value }}" @checked($value === '')><span>{{ $label }}</span></label>
                    @endforeach
                </fieldset>
                <div class="catalog-search-field">
                    <label class="sr-only" for="home-q">Kata kunci</label>
                    <x-icon name="search" size="20" />
                    <input id="home-q" name="q" maxlength="150" placeholder="Judul, nama penulis, DOI, atau ISSN" autocomplete="off">
                    <button class="button" type="submit">Cari</button>
                </div>
            </form>
            <p class="catalog-search-hint">Contoh: <a href="{{ route('repository.search', ['type' => 'publikasi', 'sinta_rank' => 2]) }}">jurnal SINTA 2</a>, <a href="{{ route('repository.search', ['type' => 'publikasi', 'scopus_indexed' => 1]) }}">artikel terindeks Scopus</a>, <a href="{{ route('repository.search', ['type' => 'publikasi', 'year' => now()->year]) }}">terbitan {{ now()->year }}</a>.</p>
        </div>
        <div class="home-visual">
            <figure class="home-visual-photo">
                <img src="{{ asset('images/library.webp') }}" width="1400" height="1294" alt="Lorong rak buku perpustakaan dengan lampu gantung" fetchpriority="high" decoding="async">
                <figcaption>Foto: Janko Ferlič / Unsplash</figcaption>
            </figure>
        <aside class="holdings" aria-labelledby="holdings-title">
            <h2 id="holdings-title">Koleksi publik</h2>
            <table class="holdings-table">
                <caption class="sr-only">Jumlah karya yang dapat diakses publik</caption>
                <tbody>
                    <tr><th scope="row"><a href="{{ route('repository.search', ['type' => 'publikasi']) }}">Artikel jurnal</a></th><td data-count="{{ $stats['Jurnal'] }}">{{ number_format($stats['Jurnal'], 0, ',', '.') }}</td></tr>
                    <tr><th scope="row"><a href="{{ route('repository.search', ['type' => 'buku']) }}">Buku</a></th><td data-count="{{ $stats['Buku'] }}">{{ number_format($stats['Buku'], 0, ',', '.') }}</td></tr>
                    <tr><th scope="row"><a href="{{ route('repository.search', ['type' => 'hki']) }}">Kekayaan intelektual</a></th><td data-count="{{ $stats['HKI'] }}">{{ number_format($stats['HKI'], 0, ',', '.') }}</td></tr>
                    <tr><th scope="row"><a href="{{ route('repository.lecturers') }}">Dosen di direktori</a></th><td data-count="{{ $stats['Dosen'] }}">{{ number_format($stats['Dosen'], 0, ',', '.') }}</td></tr>
                </tbody>
            </table>
            <h3>Artikel terindeks</h3>
            <dl class="holdings-index">
                <div><dt>SINTA 1&ndash;6</dt><dd data-count="{{ $sintaTotal }}">{{ number_format($sintaTotal, 0, ',', '.') }}</dd></div>
                <div><dt>Scopus</dt><dd data-count="{{ $indexing['scopus'] }}">{{ number_format($indexing['scopus'], 0, ',', '.') }}</dd></div>
            </dl>
            <p class="holdings-note">Diperbarui otomatis dari data karya yang telah diterbitkan.</p>
        </aside>
        </div>
    </div>
</section>

<section class="container home-section" aria-labelledby="latest-title" data-reveal>
    <div class="home-section-head">
        <h2 id="latest-title">Baru diterbitkan</h2>
        <a class="arrow-link" href="{{ route('repository.search') }}">Lihat semua karya</a>
    </div>
    <div class="record-list" data-reveal-group>
        @forelse ($latest as $item)
            @include('partials.catalog-record')
        @empty
            <div class="empty-state">
                <h3>Belum ada karya yang diterbitkan</h3>
                <p>Karya yang sudah diverifikasi dan dibuka untuk publik akan muncul di sini.</p>
            </div>
        @endforelse
    </div>
</section>

<section class="container home-section" aria-labelledby="browse-title" data-reveal>
    <h2 id="browse-title">Telusuri koleksi</h2>
    <div class="browse-columns" data-reveal-group>
        <nav aria-labelledby="browse-type">
            <h3 id="browse-type">Jenis karya</h3>
            <ul>
                <li><a href="{{ route('repository.search', ['type' => 'publikasi']) }}">Artikel jurnal dan prosiding</a><span>{{ number_format($stats['Jurnal'], 0, ',', '.') }}</span></li>
                <li><a href="{{ route('repository.search', ['type' => 'buku']) }}">Buku ajar dan monograf</a><span>{{ number_format($stats['Buku'], 0, ',', '.') }}</span></li>
                <li><a href="{{ route('repository.search', ['type' => 'hki']) }}">Hak cipta dan paten</a><span>{{ number_format($stats['HKI'], 0, ',', '.') }}</span></li>
            </ul>
        </nav>
        <nav aria-labelledby="browse-sinta">
            <h3 id="browse-sinta">Peringkat SINTA</h3>
            <ul class="browse-ranks">
                @foreach (range(1, 6) as $rank)
                    <li><a href="{{ route('repository.search', ['type' => 'publikasi', 'sinta_rank' => $rank]) }}">SINTA {{ $rank }}</a><span>{{ number_format($indexing['sinta'][$rank] ?? 0, 0, ',', '.') }}</span></li>
                @endforeach
            </ul>
        </nav>
        <nav aria-labelledby="browse-people">
            <h3 id="browse-people">Penulis dan sumber</h3>
            <ul>
                <li><a href="{{ route('repository.lecturers') }}">Direktori dosen UMIBA</a><span>{{ number_format($stats['Dosen'], 0, ',', '.') }}</span></li>
                <li><a href="{{ route('repository.search', ['type' => 'publikasi', 'scopus_indexed' => 1]) }}">Terindeks Scopus</a><span>{{ number_format($indexing['scopus'], 0, ',', '.') }}</span></li>
                <li><a href="{{ route('repository.search', ['sort' => 'title']) }}">Semua karya, urut judul</a></li>
            </ul>
        </nav>
    </div>
</section>

<section class="container home-section home-guide" id="panduan" aria-labelledby="guide-title" data-reveal>
    <div>
        <figure class="home-guide-photo">
            <img src="{{ asset('images/research.webp') }}" width="1000" height="662" alt="Dua peneliti menelaah grafik hasil riset di atas meja" loading="lazy" decoding="async">
            <figcaption>Foto: UX Indonesia / Unsplash</figcaption>
        </figure>
        <h2 id="guide-title">Mengajukan karya ke repositori</h2>
        <p>Dosen, mahasiswa, dan peneliti mitra yang sudah memiliki akun dapat mengajukan karya dari ruang kerja. Karya baru tampil di sini setelah diperiksa verifikator dan diterbitkan pengelola LPPM.</p>
        @auth
            <a class="button" href="{{ route('admin.works.create', 'publikasi') }}">Tambah karya</a>
        @else
            <a class="button" href="{{ route('login') }}">Masuk ke ruang kerja</a>
        @endauth
    </div>
    <ol class="guide-steps" data-reveal-group>
        <li><strong>Lengkapi data karya</strong><span>Judul, penulis, dan tahun. Pilih penulis dari direktori atau tambahkan yang baru dengan NIDN.</span></li>
        <li><strong>Isi identitas terbitan</strong><span>Jurnal atau penerbit, DOI, ISBN/ISSN, serta peringkat SINTA dan Scopus bila ada.</span></li>
        <li><strong>Unggah PDF dan atur aksesnya</strong><span>Tentukan apakah dokumen boleh diunduh publik, lalu simpan sebagai draf.</span></li>
        <li><strong>Ajukan verifikasi</strong><span>Verifikator memeriksa kelengkapan. Bila perlu revisi, catatannya tampil di halaman karya.</span></li>
    </ol>
</section>

<section class="container home-section" aria-labelledby="faq-title" data-reveal>
    <h2 id="faq-title">Pertanyaan umum</h2>
    <div class="faq">
        <details><summary>Mengapa sebagian karya tidak memiliki PDF?</summary><p>Akses metadata dan dokumen diatur terpisah. PDF hanya dapat diunduh bila penulis dan pengelola membukanya untuk publik dan file telah lolos pemeriksaan keamanan.</p></details>
        <details><summary>Bagaimana mencari karya dari program studi tertentu?</summary><p>Buka Jelajahi karya, lalu pilih fakultas atau program studi pada panel filter. Afiliasi mengikuti data dosen yang tercatat pada daftar penulis.</p></details>
        <details><summary>Data peringkat SINTA atau Scopus berasal dari mana?</summary><p>Peringkat dicatat oleh pengaju dan diperiksa verifikator saat pengajuan. Tautan sumber pengindeksan ditampilkan pada halaman karya bila tersedia.</p></details>
        <details><summary>Saya belum punya akun. Bagaimana mendaftar?</summary><p>Hubungi LPPM UMIBA. Bila pendaftaran mandiri dibuka, akun baru aktif setelah disetujui admin.</p></details>
    </div>
</section>
@endsection
