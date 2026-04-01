@if(isset($seo))
    {{ $seo }}
@else

    <meta name="description" content="{{ config('blog.seo.description') }}">

    <meta property="og:site_name" content="{{ config('blog.name_small') }}">
    <meta property="og:locale" content="en_US">
    <meta property="og:description" content="{{ config('blog.seo.description') }}">
    <meta property="og:url" content="{{ request()->fullUrl() }}">
    {{--
    <script type='application/ld+json'>
    {
        "@context":"http:\/\/schema.org",
        "@type":"WebSite",
        "@id":"#website",
        "url":"https:\/\/blog.maxham.de\/",
        "name":"blog.maxham.de",
        "alternateName":"A blog on modern PHP and Laravel"
    }

    </script>
    --}}

    {{--
    <script type='application/ld+json'>
    {
        "@context":"http:\/\/schema.org",
        "@type":"Person",
        "sameAs":["https:\/\/x.com\/freekmurze"],
        "@id":"#person",
        "name":"Freek Van der Herten"
    }

    </script>
    --}}
@endif
