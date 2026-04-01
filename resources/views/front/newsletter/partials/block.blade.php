<div data-no-index class="-mx-4 sm:mx-0 p-4 sm:p-6 md:p-8 bg-yellow-50 border-b-5 border-yellow-200 text-sm text-gray-700 {{ $class ?? '' }} markup">
    @if(empty($hideIntro))
        <p class="font-extrabold text-2xl leading-tight mb-2 text-black">
            Join the newsletter
        </p>
        <p class="mb-4 text-base text-gray-600 leading-relaxed">
            Occasional thoughts on Laravel, PHP, and building real-world applications — straight from what I’m working on.
        </p>
    @endif

    @include('front.newsletter.partials.form', ['class' => 'mb-4'])

    <p class="text-xs text-gray-500">
        The newsletter is on a little break right now — see you soon!
    </p>
{{--
    <p class="text-xs text-gray-500">
        No spam. Unsubscribe anytime.
        You can also
        <a href="{{ config('blog.socials.x_link') }}" class="text-gray-600 underline decoration-gray-300 hover:text-black hover:decoration-black transition-colors">
            follow me on X
        </a>.
    </p>
--}}

    @include('front.newsletter.partials.testimonial')
</div>
