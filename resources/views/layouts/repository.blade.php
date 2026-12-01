<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Repositori Akademik') · OSDJ LPPM UMIBA</title>
    <meta name="description"
        content="Repositori akademik LPPM Universitas Mitra Bangsa. Jelajahi jurnal, buku, dan kekayaan intelektual.">
    @include('partials.theme-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- UMIBA-BRANDING-FAVICONS-v1 -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
</head>
@php($internal = request()->is('admin*', 'profile', 'dashboard'))

<body class="{{ $internal ? 'workspace-body' : 'public-body' }}">
    <a class="skip-link" href="#main">Langsung ke konten</a>
    @if ($internal)
        <div class="workspace">
            <div class="sidebar-backdrop" data-sidebar-backdrop hidden></div>
            <aside class="sidebar" id="workspace-navigation" aria-label="Menu ruang kerja" tabindex="-1" data-sidebar>
                <div class="sidebar-brand">
                    <a class="brand" href="{{ route('admin.dashboard') }}"><x-brand /></a>
                    <button class="icon-button sidebar-close" type="button" aria-label="Tutup menu"
                        data-sidebar-close><x-icon name="close" /></button>
                </div>
                <nav aria-label="Navigasi administrasi">
                    <div class="nav-caption">Ruang kerja</div>
                    <a @class([
                        'nav-link',
                        'active' => request()->routeIs('admin.dashboard'),
                    ]) @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                        href="{{ route('admin.dashboard') }}"><x-icon name="grid" />Ringkasan</a>
                    @foreach (\App\Support\WorkType::TYPES as $key => $label)
                        @php($active = request()->route('type') === $key && request()->routeIs('admin.works.*'))
                        <a @class(['nav-link', 'active' => $active]) @if ($active) aria-current="page" @endif
                            href="{{ route('admin.works.index', $key) }}">
                            <x-icon :name="$key === 'publikasi' ? 'document' : ($key === 'buku' ? 'book' : 'shield')" />
                            {{ $key === 'hki' ? 'Kekayaan intelektual' : $label }}
                        </a>
                    @endforeach
                    @can('manage-reference')
                        <a @class(['nav-link', 'active' => request()->routeIs('admin.import.*')]) @if (request()->routeIs('admin.import.*')) aria-current="page" @endif
                            href="{{ route('admin.import.index') }}"><x-icon name="upload" />Import data</a>
                        <div class="nav-caption">Pengelolaan</div>
                        <details class="nav-group" @if (request()->routeIs('admin.reference.*')) open @endif>
                            <summary><x-icon name="layers" /><span>Data referensi</span><x-icon name="chevron-down"
                                    class="nav-chevron" size="16" /></summary>
                            <div class="nav-submenu">
                                @foreach (\App\Support\ReferenceCatalog::all() as $key => $def)
                                    @php($active = request()->route('entity') === $key)
                                    <a @class(['nav-link', 'active' => $active])
                                        @if ($active) aria-current="page" @endif
                                        href="{{ route('admin.reference.index', $key) }}">{{ $def['label'] }}</a>
                                @endforeach
                            </div>
                        </details>
                    @endcan
                    @can('manage-users')
                        <a @class(['nav-link', 'active' => request()->routeIs('admin.registrations.*')])
                            @if (request()->routeIs('admin.registrations.*')) aria-current="page" @endif
                            href="{{ route('admin.registrations.index') }}"><x-icon name="users" />Persetujuan akun</a>
                        <a @class(['nav-link', 'active' => request()->routeIs('admin.users.*')]) @if (request()->routeIs('admin.users.*')) aria-current="page" @endif
                            href="{{ route('admin.users.index') }}"><x-icon name="users" />Pengguna & akses</a>
                    @endcan
                </nav>
                <div class="sidebar-foot">
                    <a href="{{ route('home') }}"><x-icon name="globe" size="18" /><span>Halaman
                            publik</span><x-icon name="arrow-up-right" size="16" /></a>
                    <small>Repositori akademik UMIBA</small>
                </div>
            </aside>
            <div class="workspace-main" data-workspace-main>
                <header class="workspace-header">
                    <div class="workspace-location">
                        <button class="icon-button sidebar-toggle" type="button" aria-label="Buka menu navigasi"
                            aria-controls="workspace-navigation" aria-expanded="false" data-sidebar-toggle><x-icon
                                name="menu" /></button>
                        <span class="header-parent">Ruang kerja <span aria-hidden="true">/</span></span>
                        <span class="header-current">@yield('title', 'Ringkasan')</span>
                    </div>
                    <div class="user-menu"><x-theme-picker />
                        <a class="user-profile" href="{{ route('profile.edit') }}"
                            aria-label="Profil {{ auth()->user()->nama }}">
                            <span class="avatar">@if(auth()->user()->profile_photo_path)<img src="{{ route('profile.photo.show') }}" alt="" class="h-full w-full rounded-full object-cover">@else{{ mb_substr(auth()->user()->nama, 0, 1) }}@endif</span>
                            <span
                                class="user-name">{{ auth()->user()->nama }}<small>{{ str_replace('_', ' ', auth()->user()->role) }}</small></span>
                        </a>
                        <form method="post" action="{{ route('logout') }}">@csrf<button class="icon-button"
                                title="Keluar" aria-label="Keluar" type="submit"><x-icon name="logout"
                                    size="18" /></button></form>
                    </div>
                </header>
                <main id="main" class="workspace-content" tabindex="-1">@include('partials.feedback')
                    @yield('content')</main>
            </div>
        </div>
    @else
        <div class="site-bar">
            <div class="container site-bar-inner">
                <span>Universitas Mitra Bangsa</span>
                <span>Lembaga Penelitian dan Pengabdian kepada Masyarakat</span>
            </div>
        </div>
        <header class="site-header">
            <div class="container site-header-inner">
                <a class="brand" href="{{ route('home') }}"><x-brand subtitle="Repositori akademik" /></a>
                <button class="icon-button public-menu-toggle" type="button" aria-label="Buka menu navigasi"
                    aria-controls="public-navigation" aria-expanded="false" data-public-toggle><x-icon name="menu" /></button>
                <nav id="public-navigation" class="site-nav" aria-label="Navigasi publik" data-public-menu>
                    <a href="{{ route('repository.search') }}" @if (request()->routeIs('repository.search', 'repository.show')) aria-current="page" @endif>Jelajahi karya</a>
                    <a href="{{ route('repository.lecturers') }}" @if (request()->routeIs('repository.lecturers', 'repository.lecturer')) aria-current="page" @endif>Direktori dosen</a>
                    <a href="{{ route('home') }}#panduan">Panduan pengajuan</a>
                    <x-theme-picker />
                    @auth
                        <a class="button button-small" href="{{ route('admin.dashboard') }}">Ruang kerja</a>
                    @else
                        <a class="button button-small" href="{{ route('login') }}">Masuk</a>
                    @endauth
                </nav>
            </div>
        </header>
        <main id="main" tabindex="-1">@include('partials.feedback') @yield('content')</main>
        <footer class="site-footer">
            <div class="container site-footer-grid">
                <div class="site-footer-about">
                    <a class="brand" href="{{ route('home') }}"><x-brand subtitle="Repositori akademik" /></a>
                    <p>Dikelola oleh LPPM Universitas Mitra Bangsa untuk menghimpun jurnal, buku, dan kekayaan intelektual civitas akademika.</p>
                </div>
                <nav aria-label="Koleksi">
                    <h2>Koleksi</h2>
                    <a href="{{ route('repository.search', ['type' => 'publikasi']) }}">Jurnal dan artikel</a>
                    <a href="{{ route('repository.search', ['type' => 'buku']) }}">Buku dan monograf</a>
                    <a href="{{ route('repository.search', ['type' => 'hki']) }}">Kekayaan intelektual</a>
                    <a href="{{ route('repository.lecturers') }}">Direktori dosen</a>
                </nav>
                <div>
                    <h2>Akses dokumen</h2>
                    <p>Metadata karya terbuka untuk umum. PDF hanya tersedia bila penulis dan pengelola membukanya, dan setelah lolos pemeriksaan keamanan.</p>
                </div>
            </div>
            <div class="container site-footer-bottom">
                <span>&copy; {{ date('Y') }} LPPM Universitas Mitra Bangsa</span>
                <span>One Single Data Journal</span>
            </div>
        </footer>
    @endif
</body>

</html>
