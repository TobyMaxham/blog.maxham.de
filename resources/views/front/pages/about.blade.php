<x-app-layout title="About" :hide-bio="true">
    <div class="markup mb-6">
        <h1>About</h1>
    </div>

    <img
        src="{{ url('images/avatar-boxed.jpg') }}"
        alt="{{ config('blog.author') }}"
        class="sm:w-48 sm:ml-3 mb-6 sm:mb-0 sm:rounded-full sm:float-right"
    >

    <div class="markup">
        <p>
            I'm a software developer working with Laravel, PHP and Vue, building and maintaining web applications in production at
            <a href="https://tricept.de">Tricept</a>.
        </p>

        <p>
            I enjoy working on clean solutions, improving performance and figuring out why things break in production.
        </p>

        <p>
            On this blog, I write about things I learn along the way — from debugging tricky issues to performance optimizations and real-world development challenges.
        </p>

        <h2 id="projects">
            Projects
        </h2>

        <p>
            Besides my day-to-day work, I build my own projects like
            <a href="https://zhylon.net">Zhylon</a> or <a href="https://sitealarm.de">Sitealarm</a>, where I experiment with ideas, tools and workflows.
        </p>

        <p>
            This blog is a place to document what works, what doesn’t, and everything in between.
        </p>
    </div>

    <div class="mt-8 mb-8">
        @include('front.posts.partials.popular')
    </div>

    @include('front.newsletter.partials.block')
</x-app-layout>
