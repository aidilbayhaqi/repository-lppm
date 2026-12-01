<section class="page-hero" style="--hero-image: url('{{ asset($image ?? 'images/library.webp') }}')">
    <div class="container page-hero-inner">
        @isset($crumb)<a class="page-hero-crumb" href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>@endisset
        <h1>{{ $title }}</h1>
        @isset($lede)<p>{{ $lede }}</p>@endisset
        {{ $slot ?? '' }}
    </div>
</section>
