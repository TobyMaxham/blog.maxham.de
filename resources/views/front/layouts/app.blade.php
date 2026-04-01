@props(['wide' => false, 'title' => null, 'canonical' => null, 'hideBio' => false])

@include('front.layouts.partials.head')

<body class="bg-[#FAFBFC] text-[#1E293B] antialiased">

<div class="min-h-screen flex flex-col">

    @include('front.layouts.partials.analytics')
    @include('front.layouts.partials.flash')

    <!-- Sticky Header -->
    <header
        class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100 transition-shadow duration-300"
        x-data="{ scrolled: false, mobileOpen: false }"
        x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 })"
        :class="scrolled ? 'shadow-sm' : ''"
        data-no-index
    >
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-[4.5rem]">

                <!-- Logo + Title -->
                <a href="/" class="flex items-center gap-3 group">
                    <figure class="w-10 h-10 md:w-11 md:h-11 flex-shrink-0 transition-transform duration-200 group-hover:scale-105">
                        <x-blog-icon-04 />
                    </figure>
                    <div>
                        <span class="block text-base md:text-lg font-bold tracking-tight text-gray-900">
                            {{ config('blog.name') }}
                        </span>
                        <span class="hidden sm:block text-xs text-gray-400 font-medium tracking-wide">
                            {!! implode(' <span class="text-gray-200 mx-0.5">/</span> ', config('blog.seo.tags')) !!}
                        </span>
                    </div>
                </a>

                <!-- Desktop Primary Nav -->
                <nav class="hidden md:block" aria-label="Primary navigation">
                    <div class="nav-horizontal nav-primary">
                        {{ Menu::primary()
                            ->addClass('text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 transition-all duration-200')
                            ->setActiveClass('text-sm font-medium text-gray-900 bg-gray-50') }}
                    </div>
                </nav>

                <!-- Desktop: Search + Social -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ url('search') }}" class="text-sm text-gray-500 hover:text-gray-700 hover:bg-gray-50 transition-all duration-200 px-3 py-2 rounded-lg">Search</a>
                    <a href="{{ config('blog.socials.x_link') }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-gray-600 transition-colors duration-200 p-2 rounded-lg hover:bg-gray-50" aria-label="Follow on X">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                </div>

                <!-- Mobile Hamburger -->
                <button
                    @click="mobileOpen = !mobileOpen"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 transition-all duration-200"
                    :aria-expanded="mobileOpen"
                    aria-label="Menu"
                >
                    <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

            </div>
        </div>

        <!-- Mobile Dropdown -->
        <div
            x-show="mobileOpen" x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            @click.away="mobileOpen = false"
            class="md:hidden bg-white border-b border-gray-100 shadow-lg"
        >
            <div class="max-w-6xl mx-auto px-4 py-4">
                <div class="nav-mobile nav-primary">
                    {{ Menu::primary()
                        ->addClass('text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 transition-all duration-200')
                        ->setActiveClass('text-base font-bold text-gray-900 bg-blue-50') }}
                </div>
                <div class="border-t border-gray-100 pt-3 mt-3">
                    <div class="nav-mobile nav-secondary">
                        {{ Menu::secondary()
                            ->addClass('text-sm text-gray-500 hover:text-gray-700 hover:bg-gray-50 transition-all duration-200')
                            ->setActiveClass('text-sm text-gray-700') }}
                    </div>
                </div>
                <div class="border-t border-gray-100 pt-3 mt-3 px-4">
                    <a href="{{ config('blog.socials.x_link') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 transition-colors duration-200">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        Follow on X
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <div class="flex-1 max-w-6xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-8 md:pt-12 pb-16 md:pb-24">
        @if($wide)
            <main class="min-w-0">
                {{ $slot }}
            </main>
        @else
            <div class="min-[1140px]:grid min-[1140px]:grid-cols-[minmax(0,1fr)_260px] min-[1140px]:gap-16">
                <main class="min-w-0 max-w-[680px]">
                    {{ $slot }}
                </main>
                <aside data-no-index class="hidden min-[1140px]:block">
                    <div class="space-y-8">
                        @if(isset($sidebarTop))
                            {{ $sidebarTop }}
                        @endif
                        @unless($hideBio)
                            @include('front.layouts.partials.bio')
                        @endunless
                        <div class="sticky top-24">
                            @include('front.layouts.partials.carbon')
                            <x-ad/>
                        </div>
                    </div>
                </aside>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="border-t border-gray-100 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-4 flex-wrap">
                    <a href="/" class="text-sm font-semibold text-gray-700 hover:text-gray-900 transition-colors duration-200">
                        {{ config('blog.name') }}
                    </a>
                    <span class="text-gray-200">|</span>
                    <div class="nav-horizontal nav-secondary">
                        {{ Menu::secondary()
                            ->addClass('text-xs text-gray-400 hover:text-gray-600 transition-colors duration-200')
                            ->setActiveClass('text-xs text-gray-600') }}
                    </div>
                </div>
                <a href="{{ config('blog.socials.x_link') }}" target="_blank" rel="noopener noreferrer" class="text-gray-300 hover:text-gray-500 transition-colors duration-200 p-1.5" aria-label="Follow on X">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
            </div>
        </div>
    </footer>

</div>

@livewireScriptConfig

</body>
