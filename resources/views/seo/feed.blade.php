{{-- A declaração é montada em partes por causa de servidores com short_open_tag ligado --}}
{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<rss version="2.0" xmlns:dc="http://purl.org/dc/elements/1.1/">
<channel>
<title>{{ config('app.name') }}</title>
<link>{{ route('home') }}</link>
<description>{{ config('coentro.description') }}</description>
<language>pt-BR</language>
@foreach ($posts as $post)
<item>
<title>{{ $post->title }}</title>
<link>{{ $post->url() }}</link>
<guid>{{ $post->url() }}</guid>
<dc:creator>{{ $post->author->name }}</dc:creator>
<pubDate>{{ $post->published_at->toRfc2822String() }}</pubDate>
<description>{{ $post->excerpt }}</description>
</item>
@endforeach
</channel>
</rss>
