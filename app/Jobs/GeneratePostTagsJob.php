<?php

namespace App\Jobs;

use App\Models\Post;
use App\Enums\ServiceType;
use Illuminate\Bus\Queueable;
use App\Services\ServiceActive;
use App\Services\TaggingService;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class GeneratePostTagsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Post $post
    ) {}

    public function handle(TaggingService $taggingService): void
    {
        if (! ServiceActive::active(ServiceType::ANTHROPIC)) {
            return;
        }

        if ($this->post->tags->isNotEmpty()) {
            return;
        }

        $tags = $taggingService->generateTags($this->post);

        if (empty($tags)) {
            return;
        }

        $this->post->syncTags($tags);
    }
}
