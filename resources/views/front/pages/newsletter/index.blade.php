<x-app-layout title="Newsletter">

    <div class="markup mb-8">
        <h1>Newsletter</h1>
        <p>
            Every month I share what I learn from building and maintaining web applications with Laravel and Vue, working on my own projects like Zhylon and Sitealarm, and exploring new tools and techniques. That means practical tips on Laravel, PHP, and modern web development that come from real-world experience.
        </p>
        <p>
            Expect honest takes, useful tutorials, and the occasional behind-the-scenes look at how I build and ship things. Join fellow developers who already get it in their inbox.
        </p>
    </div>

    <div class="mb-8">
        @include('front.newsletter.partials.block', ['hideIntro' => true])
    </div>

    @if($latestCampaign)
        <div class="markup mb-4">
            <h2>Here's the latest edition</h2>
            <p>
                Not sure what to expect? Here's a preview of the most recent newsletter.
            </p>
        </div>
        <div class="mb-8">
            @include('front.newsletter.partials.email-card', ['campaign' => $latestCampaign])
        </div>
    @endif

    <div class="markup mb-8">
        <h2>Archive</h2>
        <p>
            Missed an edition? No worries. Every newsletter is kept in <a href="{{ route('newsletter.archive.index') }}">the archive</a>, so you can always go back and find that tip or link you vaguely remember reading about.
        </p>
    </div>

</x-app-layout>
