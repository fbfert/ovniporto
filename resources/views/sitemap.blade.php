{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
{{-- Each public page in its three languages, each URL listing the others (hreflang). --}}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($entries as $entry)
@php($versions = \App\Http\Localization\LocalizedPaths::versions($entry->path))
@foreach ($versions as $locale => $path)
    <url>
        <loc>{{ $baseUrl }}{{ $path === '/' ? '' : $path }}</loc>
@if ($entry->lastModified)
        <lastmod>{{ $entry->lastModified->format('Y-m-d') }}</lastmod>
@endif
@if (count($versions) > 1)
@foreach ($versions as $alternateLocale => $alternatePath)
        <xhtml:link rel="alternate" hreflang="{{ $alternateLocale }}" href="{{ $baseUrl }}{{ $alternatePath === '/' ? '' : $alternatePath }}"/>
@endforeach
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ $baseUrl }}{{ $versions['pt-BR'] === '/' ? '' : $versions['pt-BR'] }}"/>
@endif
    </url>
@endforeach
@endforeach
</urlset>
