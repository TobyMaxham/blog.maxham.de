<x-app-layout title="Advertising">
    <div class="markup">
        <h1>Advertising</h1>

        <p>
            This blog is focused on Laravel, PHP and modern web development. It’s read by developers interested in real-world problems, performance and building production-ready applications.
        </p>

        <p>
            If you’d like to promote a product, tool or service that is relevant to this audience, feel free to reach out at
            <a href="mailto:{{ config('blog.advertising.contact_mail') }}">{{ config('blog.advertising.contact_mail') }}</a>.
        </p>

        <h2>The blog</h2>

        <p>
            A small number of sponsorship spots are available directly on the blog. Ads are simple, text-based and clearly marked as <strong>(sponsored)</strong>.
        </p>

        <p>
            Each sponsorship consists of a short text (2–3 sentences) and can include links. No images or flashy banners — the goal is to keep the reading experience clean and focused.
        </p>

        <p>
            Sponsorships can be placed across the blog or on specific posts and will be visible for a fixed period of time.
        </p>

        <h2>Notes</h2>

        <p>
            I only accept sponsorships that are relevant to developers and align with the content of this blog.
        </p>

        <p>
            The goal is to keep this site useful and trustworthy — not overloaded with ads.
        </p>
    </div>
</x-app-layout>
