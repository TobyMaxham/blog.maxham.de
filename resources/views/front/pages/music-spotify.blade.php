<x-app-layout title="Music">

    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight mb-2">Music</h1>
        <p class="text-[15px] text-gray-500 leading-relaxed">
            This section was supposed to show what I'm currently listening to via the Spotify API.
        </p>

        <p class="text-[15px] text-gray-500 leading-relaxed mt-3">
            However, Spotify now restricts API access behind a Premium subscription — even for basic personal use.
            Blocking simple developer use cases like this feels unnecessary and hard to justify.
        </p>

        <p class="text-[15px] text-gray-500 leading-relaxed mt-3">
            Until that changes, there's nothing to show here.
        </p>
    </div>

    @if($nowPlaying)
        {{-- Now Playing --}}
        <div class="mb-10">
            <div class="flex items-center gap-2 mb-4">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
                </span>
                <span class="text-xs font-semibold text-green-600 uppercase tracking-wider">Now Playing</span>
            </div>

            <a href="{{ $nowPlaying['url'] }}" target="_blank" rel="noopener noreferrer"
               class="flex items-center gap-5 bg-white rounded-2xl p-5 border border-green-100 shadow-sm hover:shadow-md transition-all duration-200 group">
                @if($nowPlaying['image'])
                    <img src="{{ $nowPlaying['image'] }}" alt="{{ $nowPlaying['album'] }}"
                         class="w-20 h-20 rounded-xl object-cover flex-shrink-0 shadow-sm">
                @endif
                <div class="min-w-0">
                    <p class="font-bold text-gray-900 text-base truncate group-hover:text-green-600 transition-colors duration-200">
                        {{ $nowPlaying['title'] }}
                    </p>
                    <p class="text-sm text-gray-500 truncate mt-0.5">{{ $nowPlaying['artist'] }}</p>
                    <p class="text-xs text-gray-400 truncate mt-0.5">{{ $nowPlaying['album'] }}</p>
                </div>
                <div class="ml-auto flex-shrink-0 text-green-400 group-hover:text-green-600 transition-colors duration-200">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.779-.179-.899-.539-.12-.421.18-.78.54-.9 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.301 1.02zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.241 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.419 1.56-.299.421-1.02.599-1.559.3z"/></svg>
                </div>
            </a>
        </div>
    @endif

    @if($recentlyPlayed)
        <div>
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-5">
                Recently Played
            </h2>

            <div class="space-y-2">
                @foreach($recentlyPlayed as $track)
                    <a href="{{ $track['url'] }}" target="_blank" rel="noopener noreferrer"
                       class="flex items-center gap-4 bg-white rounded-xl px-4 py-3 border border-gray-100 hover:border-gray-200 hover:shadow-sm transition-all duration-200 group">
                        @if($track['image'])
                            <img src="{{ $track['image'] }}" alt="{{ $track['album'] }}"
                                 class="w-11 h-11 rounded-lg object-cover flex-shrink-0">
                        @else
                            <div class="w-11 h-11 rounded-lg bg-gray-100 flex-shrink-0"></div>
                        @endif

                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-gray-800 truncate group-hover:text-blue-600 transition-colors duration-200">
                                {{ $track['title'] }}
                            </p>
                            <p class="text-xs text-gray-400 truncate mt-0.5">
                                {{ $track['artist'] }}
                            </p>
                        </div>

                        <div class="flex-shrink-0 text-gray-200 group-hover:text-gray-400 transition-colors duration-200">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.779-.179-.899-.539-.12-.421.18-.78.54-.9 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.301 1.02zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.241 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.419 1.56-.299.421-1.02.599-1.559.3z"/></svg>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if(! config('services.spotify.refresh_token'))
        <div class="bg-gray-50 rounded-2xl p-8 text-center border border-gray-100">
            <p class="text-sm text-gray-400">Spotify is not configured yet.</p>
        </div>
    @endif

</x-app-layout>
