<x-app-layout :wide="true">
    @if($posts->onFirstPage())
        <div class="min-[1140px]:grid min-[1140px]:grid-cols-[minmax(0,1fr)_260px] min-[1140px]:gap-16">
            <main class="min-w-0 max-w-[680px]">
                @include('front.posts.partials.list')

                {{ $posts->links() }}
            </main>

            <aside class="hidden min-[1140px]:block" data-no-index>
                <div class="space-y-8">
                    @include('front.pages.partials.homepage-sidebar')
                    <div class="sticky top-24">
                        <x-ad/>
                    </div>
                </div>
            </aside>
        </div>
    @else
        <div class="max-w-[680px]">
            @include('front.posts.partials.list')

            {{ $posts->links() }}
        </div>
    @endif
</x-app-layout>
