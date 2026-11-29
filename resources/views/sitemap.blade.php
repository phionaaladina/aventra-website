{{-- sitemap.xml for search engines (SitemapController) --}}
{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($pages as $page)
    <url>
        <loc>{{ $page['url'] }}</loc>
@if ($page['lastModified'])
        <lastmod>{{ $page['lastModified'] }}</lastmod>
@endif
        <priority>{{ $page['priority'] }}</priority>
    </url>
@endforeach
</urlset>
