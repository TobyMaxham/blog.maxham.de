<x-app-layout :title="$post->title" :canonical="$canonical ?? $post->external_url">
    <x-post-header :post="$post" class="mb-8" :showTags="true">

        {!! $post->html !!}

        @unless($post->isTweet())
            @if($post->external_url)
                <p class="mt-6">
                    <a href="{{ $post->external_url }}" target="_blank" rel="noopener noreferrer">
                        Read more</a>
                    <span class="text-xs text-gray-700">[{{ $post->external_url_host }}]</span>
                </p>
            @endif
        @endunless
    </x-post-header>

    @include('front.posts.partials.post-navigation')

    <div class="mb-8">
        @include('front.posts.partials.share')
    </div>

    <div class="mb-8 giscus">
        <script src="https://giscus.app/client.js"
                data-repo="{{ config('blog.giscus.repo') }}"
                data-repo-id="{{ config('blog.giscus.repo_id') }}"
                data-category="{{ config('blog.giscus.category') }}"
                data-category-id="{{ config('blog.giscus.category_id') }}"
                data-mapping="{{ config('blog.giscus.mapping') }}"
                data-strict="{{ config('blog.giscus.strict') }}"
                data-reactions-enabled="{{ config('blog.giscus.reactions_enabled') }}"
                data-emit-metadata="{{ config('blog.giscus.emit_metadata') }}"
                data-input-position="{{ config('blog.giscus.input_position') }}"
                data-theme="{{ config('blog.giscus.theme') }}"
                data-lang="{{ config('blog.giscus.lang') }}"
                data-loading="{{ config('blog.giscus.loading') }}"
                crossorigin="{{ config('blog.giscus.crossorigin') }}"
                async>
        </script>
    </div>

    @include('front.newsletter.partials.block', [
        'class' => 'mb-8',
    ])

    @include('front.posts.partials.keep-reading')

    <p data-no-index class="text-sm text-gray-600 mb-8">
        Found something interesting to share? <a href="{{ route('community.link.create') }}" class="underline hover:text-black">Submit a link</a> to the <a href="{{ route('community.index') }}" class="underline hover:text-black">community section</a>.
    </p>

    @unless($post->isTweet())
        <x-og-image view="og-images.post" :data="['post' => $post]" />
    @endunless

    <x-slot name="seo">
        <meta property="og:site_name" content="{{ config('blog.name_small') }}"/>
        <meta property="og:locale" content="en_US"/>
        <meta property="og:type" content="article"/>
        <meta property="og:url" content="{{ request()->fullUrl() }}"/>
        <meta property="og:title" content="{{ $post->title }} | {{ config('blog.name_small') }}"/>
        <meta property="og:description" content="{{ $post->plain_text_excerpt }}"/>

        @foreach($post->tags as $tag)
            <meta property="article:tag" content="{{ $tag->name }}"/>
        @endforeach

        <meta property="article:published_time" content="{{ $post->publish_date?->toIso8601String() }}"/>
        <meta property="og:updated_time" content="{{ $post->updated_at->toIso8601String() }}"/>
        <meta name="twitter:description" content="{{ $post->plain_text_excerpt }}"/>
        <meta name="twitter:title" content="{{ $post->title }} | {{ config('blog.name_small') }}"/>
        <meta name="twitter:site" content="{{ '@'.config('blog.socials.x_handle') }}"/>
        <meta name="twitter:creator" content="{{ '@'.config('blog.socials.x_handle') }}"/>

        <x-schema-markup
            :post="$post"
            :breadcrumbs="[
                ['name' => 'Home', 'url' => route('home')],
                ['name' => $post->isOriginal() ? 'Originals' : 'Home', 'url' => $post->isOriginal() ? route('originals') : route('home')],
                ['name' => $post->title, 'url' => $post->url],
            ]"
        />
    </x-slot>
</x-app-layout>
