<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Services\Music\Releases;
use App\Services\Music\SpotifyService;

class MusicController
{
    public function __invoke(SpotifyService $spotify): View
    {
        $recentlyPlayed = [];
        $nowPlaying = [
            'url'    => route('home'),
            // 'image'  => 'https://i.scdn.co/image/ab67616d0000b273e0b1b9c38e5c3b6f6b6c6b6c',
            'image'  => 'https://placehold.co/95x95/lightgreen/black?text=Premium\nRequired',
            'album'  => 'Premium Required',
            'title'  => 'This Track Requires Spotify Premium',
            'artist' => 'Spotify',
        ];

        return view('front.pages.music-spotify', compact('nowPlaying', 'recentlyPlayed'));
    }

    public function oldShow(): View
    {
        $releases = Releases::all();

        return view('front.pages.music', compact('releases'));
    }

    private function useSpotify(SpotifyService $spotify): View
    {
        $recentlyPlayed = [];
        if (config('services.spotify.refresh_token')) {
            $nowPlaying = $spotify->getNowPlaying();
            $recentlyPlayed = $spotify->getRecentlyPlayed(8);
        }

        return view('front.pages.music-spotify', compact('nowPlaying', 'recentlyPlayed'));
    }
}
