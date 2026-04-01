<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#FAFBFC">
<meta name="mobile-web-app-capable" content="yes">
<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
<link href="{{ config('blog.socials.github_url') }}" rel="me">
@if($title ?? null)
<title>{{ $title }} - {{ config('blog.seo.title') }}</title>
@else
<title>{{ config('blog.seo.title') }}</title>
@endif
@if($canonical ?? null)
<link rel="canonical" href="{{ $canonical }}" />
@endif
@include('feed::links')
@include('front.layouts.partials.seo')

@vite(['resources/js/app.js'])

<link href="{{ config('blog.socials.x_link') }}" rel="me">

@php
echo '<script type="application/ld+json">' . json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => config('blog.name'),
    'url' => url('/'),
    'description' => config('blog.seo.title'),
    'author' => [
        '@type' => 'Person',
        'name' => config('blog.author'),
        'url' => route('about'),
    ],
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => [
            '@type' => 'EntryPoint',
            'urlTemplate' => route('search').'?query={search_term_string}',
        ],
        'query-input' => 'required name=search_term_string',
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
@endphp

@if(! empty(config('blog.analytics.site_id')))

<script>
    var _paq = window._paq = window._paq || [];
    _paq.push(['trackPageView']);
    _paq.push(['enableLinkTracking']);
    _paq.push(['enableHeartBeatTimer', 10]);
    (function() {
        var u="//analytics.zhylon.net/";
        _paq.push(['setTrackerUrl', u+'api/analytics']);
        _paq.push(['setSiteId', '{{ config('blog.analytics.site_id') }}']);
        var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
        g.async=true; g.src=u+'analytics.js'; s.parentNode.insertBefore(g,s);
    })();
</script>
@endif

    <style>[x-cloak] { display: none !important; }</style>
</head>
