{{-- Sharing metadata from App\Http\Seo\Seo: present even when the SSR process is down. --}}
<meta name="description" content="{{ $seo['description'] }}">
<meta name="robots" content="{{ $seo['robots'] }}">
<link rel="canonical" href="{{ $seo['canonical'] }}">
<meta property="og:type" content="{{ $seo['type'] === 'article' ? 'article' : 'website' }}">
<meta property="og:site_name" content="OVNIPORTO Lages">
<meta property="og:locale" content="{{ $seo['ogLocale'] ?? 'pt_BR' }}">
@foreach ($seo['alternates'] ?? [] as $alternate)
@if ($alternate['locale'] !== ($seo['locale'] ?? 'pt-BR'))
<meta property="og:locale:alternate" content="{{ \App\Domain\Localization\SiteLocale::from($alternate['locale'])->openGraph() }}">
@endif
<link rel="alternate" hreflang="{{ $alternate['locale'] }}" href="{{ $alternate['href'] }}">
@if ($alternate['locale'] === 'pt-BR')
<link rel="alternate" hreflang="x-default" href="{{ $alternate['href'] }}">
@endif
@endforeach
<meta property="og:title" content="{{ $seo['fullTitle'] }}">
<meta property="og:description" content="{{ $seo['description'] }}">
<meta property="og:url" content="{{ $seo['canonical'] }}">
<meta property="og:image" content="{{ $seo['image'] }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo['fullTitle'] }}">
<meta name="twitter:description" content="{{ $seo['description'] }}">
<meta name="twitter:image" content="{{ $seo['image'] }}">
@foreach ($seo['jsonLd'] as $item)
<script type="application/ld+json">{!! json_encode($item, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endforeach
