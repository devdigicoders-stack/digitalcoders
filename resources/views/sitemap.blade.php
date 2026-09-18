{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"
        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9
        http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">

    <!-- Static Main Pages -->
    <url>
        <loc>{{ url('/') }}</loc>
        <lastmod>{{ date('c') }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.00</priority>
    </url>

    <url>
        <loc>{{ route('blogs.index') }}</loc>
        <lastmod>{{ date('c') }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.85</priority>
    </url>

    <url>
        <loc>{{ route('terms') }}</loc>
        <lastmod>{{ date('c') }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.50</priority>
    </url>

    <url>
        <loc>{{ route('privacy') }}</loc>
        <lastmod>{{ date('c') }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.50</priority>
    </url>

    <!-- Dynamic Blog Details Pages -->
    @foreach ($blogs as $blog)
        @php
            $blogSlug = !empty($blog['url']) ? $blog['url'] : ($blog['id'] ?? null);
            $blogDate = !empty($blog['updated_at']) 
                ? $blog['updated_at'] 
                : (!empty($blog['date']) 
                    ? $blog['date'] 
                    : (!empty($blog['created_at']) 
                        ? $blog['created_at'] 
                        : (!empty($blog['added_on']) ? $blog['added_on'] : null)));
            $blogImg = !empty($blog['img']) ? (str_starts_with($blog['img'], 'http') ? $blog['img'] : url($blog['img'])) : null;
        @endphp
        @if (!empty($blogSlug))
        <url>
            <loc>{{ route('blogs.show', $blogSlug) }}</loc>
            <lastmod>{{ !empty($blogDate) ? date('c', strtotime($blogDate)) : date('c') }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.75</priority>
            @if($blogImg)
            <image:image>
                <image:loc>{{ $blogImg }}</image:loc>
                <image:title>{{ $blog['title'] ?? '' }}</image:title>
            </image:image>
            @endif
        </url>
        @endif
    @endforeach

</urlset>
