<?php

namespace App\Services\Twitter;

use App\Enums\ServiceType;
use App\Services\ServiceActive;
use Abraham\TwitterOAuth\TwitterOAuth;

class Twitter
{
    protected TwitterOAuth $twitter;

    public function __construct(TwitterOAuth $twitter)
    {
        $this->twitter = $twitter;
    }

    public function tweet(string $text): ?array
    {
        if (! app()->environment('production')) {
            return null;
        }

        if (! ServiceActive::active(ServiceType::X)) {
            return null;
        }

        return (array) $this->twitter->post('tweets', compact('text'));
    }
}
