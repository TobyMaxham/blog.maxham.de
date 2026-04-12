<?php

namespace App\Actions;

use App\Models\Post;
use App\Jobs\TootPostJob;
use App\Enums\ServiceType;
use App\Jobs\TweetPostJob;
use App\Jobs\PostOnBlueskyJob;
use App\Services\ServiceActive;
use Spatie\OgImage\Facades\OgImage;
use App\Jobs\PurgeCloudflareCacheJob;
use Spatie\ResponseCache\Facades\ResponseCache;

class PublishPostAction
{
    public function execute(Post $post)
    {
        // Detect the transition from "not live" to "live".
        // This covers both manual publishing and the scheduled publish command,
        // while editing an already published post leaves this flag false.
        $isGoingLiveNow = false == $post->getOriginal('published');

        $post->published = true;

        // Preserve any user-defined schedule date; only fall back to now()
        // when no publish date has been set yet.
        if (is_null($post->publish_date)) {
            $post->publish_date = now();
        }

        $post->save();

        // Always clear the cache so the latest version is served
        ResponseCache::clear();
        dispatch(new PurgeCloudflareCacheJob);

        // Always regenerate the OG image (title or content may have changed)
        if (ServiceActive::active(ServiceType::BROWSERSHOT)) {
            dispatch(function () use ($post) {
                OgImage::generateForUrl($post->url);
            });
        }

        // Announce on social media only on the initial transition to live
        if ($isGoingLiveNow) {
            dispatch(new TweetPostJob($post))->delay(now()->addSeconds(20));
            dispatch(new TootPostJob($post))->delay(now()->addSeconds(20));
            dispatch(new PostOnBlueskyJob($post))->delay(now()->addSeconds(20));
        }
    }
}
