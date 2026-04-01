<x-app-layout title="Music">

    <div class="mb-10">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight mb-2">Music</h1>
        <p class="text-[15px] text-gray-500 leading-relaxed">
            Albums and releases I keep coming back to.
        </p>
    </div>

    @foreach($releases as $group => $groupReleases)
        <div class="mb-12">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-5">
                {{ $group }}
            </h2>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @foreach($groupReleases as $release)
                    <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-md transition-all duration-200">
                        <div class="aspect-square bg-gray-50 overflow-hidden">
                            <img
                                src="{{ $release['artwork'] }}"
                                alt="{{ $release['title'] }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                loading="lazy"
                            >
                        </div>
                        <div class="p-3">
                            <p class="text-sm font-semibold text-gray-900 leading-snug mb-2">
                                {{ $release['title'] }}
                            </p>
                            <div class="flex flex-wrap gap-x-2 gap-y-1">
                                @foreach($release['links'] as $label => $url)
                                    <a
                                        href="{{ trim($url) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center text-xs text-blue-500 hover:text-blue-700 transition-colors duration-200"
                                    >
                                        {{ $label }}
                                    </a>
                                    @if(! $loop->last)
                                        <span class="text-gray-200 text-xs">·</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

</x-app-layout>
