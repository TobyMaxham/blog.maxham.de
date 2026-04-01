<?php

namespace App\Services\Music;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class SpotifyService
{
    private string $tokenUrl = 'https://accounts.spotify.com/api/token';

    private string $apiBase = 'https://api.spotify.com/v1';

    private function getAccessToken(): string
    {
        return Cache::remember('spotify_access_token', 3300, function () {
            $response = Http::asForm()
                ->withBasicAuth(
                    config('services.spotify.client_id'),
                    config('services.spotify.client_secret'),
                )
                ->post($this->tokenUrl, [
                    'grant_type'    => 'refresh_token',
                    'refresh_token' => config('services.spotify.refresh_token'),
                ]);

            return $response->json('access_token', '');
        });
    }

    public function getNowPlaying(): ?array
    {
        $response = Http::withToken($this->getAccessToken())
            ->get("{$this->apiBase}/me/player/currently-playing");

        if (204 === $response->status() || $response->failed()) {
            return null;
        }

        $data = $response->json();

        if (! ($data['is_playing'] ?? false) || ($data['currently_playing_type'] ?? '') !== 'track') {
            return null;
        }

        return $this->formatTrack($data['item']);
    }

    /** @return array<int, array<string, mixed>> */
    public function getRecentlyPlayed(int $limit = 8): array
    {
        $response = Http::withToken($this->getAccessToken())
            ->get("{$this->apiBase}/me/player/recently-played", ['limit' => $limit]);

        if ($response->failed()) {
            return [];
        }

        return collect($response->json('items', []))
            ->map(fn (array $item) => $this->formatTrack($item['track']))
            ->unique('id')
            ->values()
            ->all();
    }

    /** @return array<string, mixed> */
    private function formatTrack(array $track): array
    {
        $images = $track['album']['images'] ?? [];

        return [
            'id'     => $track['id'],
            'title'  => $track['name'],
            'artist' => collect($track['artists'])->pluck('name')->join(', '),
            'album'  => $track['album']['name'],
            'image'  => $images[1]['url'] ?? $images[0]['url'] ?? null,
            'url'    => $track['external_urls']['spotify'] ?? null,
        ];
    }
}
