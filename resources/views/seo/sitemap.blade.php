{{-- A declaração é montada em partes por causa de servidores com short_open_tag ligado --}}
{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($pages as $url)
<url><loc>{{ $url }}</loc></url>
@endforeach
@foreach ($posts as $post)
<url><loc>{{ $post->url() }}</loc><lastmod>{{ $post->updated_at->toDateString() }}</lastmod></url>
@endforeach
@foreach ($categories as $category)
<url><loc>{{ route('categories.show', $category) }}</loc></url>
@endforeach
@foreach ($authors as $author)
<url><loc>{{ route('authors.show', $author) }}</loc></url>
@endforeach
</urlset>
