<?php

namespace App\Jobs;

use App\Models\Post;
use App\Enums\ServiceType;
use Illuminate\Bus\Queueable;
use App\Services\ServiceActive;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\Attributes\WithoutRelations;
use Spatie\BlueskyNotificationChannel\BlueskyPost;
use Spatie\BlueskyNotificationChannel\BlueskyService;
use Spatie\BlueskyNotificationChannel\Embeds\External;

class PostOnBlueskyJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        #[WithoutRelations]
        public Post $post,
    ) {}

    public function handle(): void
    {
        if (! ServiceActive::active(ServiceType::BLUESKY)) {
            return;
        }

        if (! $this->post->send_automated_tweet) {
            return;
        }

        if ($this->post->posted_on_bluesky) {
            return;
        }

        if ($this->post->isTweet()) {
            return;
        }

        $blueskyPost = BlueskyPost::make()
            ->text($this->post->toBlueskyText())
            ->withoutAutomaticEmbeds()
            ->language(['en-US'])
            ->embed(new External(
                uri: $this->post->promotional_url,
                title: $this->post->title,
                description: $this->post->text,
            ));

        app(BlueskyService::class)->createPost($blueskyPost);

        $this->post->update(['posted_on_bluesky' => true]);
    }
}
