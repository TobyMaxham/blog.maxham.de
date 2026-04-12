<?php

namespace App\Actions;

use App\Models\Post;
use App\Enums\ServiceType;
use App\Services\ServiceActive;
use App\Jobs\GeneratePostTagsJob;
use Illuminate\Support\Facades\Bus;
use Spatie\OgImage\Facades\OgImage;
use App\Jobs\ComputeRelatedPostsJob;
use App\Jobs\PurgeCloudflareCacheJob;
use App\Jobs\GeneratePostEmbeddingJob;
use Spatie\ResponseCache\Facades\ResponseCache;

class HandlePostSavedAction
{
    public function execute(Post $post): void
    {
        Post::withoutEvents(function () use ($post) {
            (new ConvertPostTextToHtmlAction)->execute($post);

            if ($post->isPartOfSeries()) {
                $post->getAllPostsInSeries()->each(function (Post $post) {
                    (new ConvertPostTextToHtmlAction)->execute($post);
                });
            }
        });

        if (app()->runningUnitTests()) {
            return;
        }

        if ($post->published) {
            Post::withoutEvents(function () use ($post) {
                (new PublishPostAction)->execute($post);
            });

            if (config('ai.providers.openai.key')) {
                Bus::chain([
                    // new GeneratePostEmbeddingJob($post),
                    // new ComputeRelatedPostsJob($post),
                ])->dispatch();
            }

            if (config('ai.providers.anthropic.key') && $post->tags->isEmpty()) {
                GeneratePostTagsJob::dispatch($post);
            }

            return;
        }

        $chain = [];
        if (ServiceActive::active(ServiceType::BROWSERSHOT)) {
            $chain[] = fn () => OgImage::generateForUrl($post->preview_url);
        }

        $chain[] = fn () => ResponseCache::clear();
        $chain[] = new PurgeCloudflareCacheJob;

        Bus::chain($chain)->dispatch();
    }
}
