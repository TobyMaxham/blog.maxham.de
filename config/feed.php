<?php

use App\Models\Post;

return [
    'feeds' => [
        'main' => [
            'url'         => '',
            'title'       => 'blog.maxham.de - all blogposts',
            'items'       => [Post::class, 'getFeedItems'],
            'description' => 'All blogposts on blog.maxham.de',
            'language'    => 'en-US',
            'format'      => 'atom',
            'view'        => 'feed::atom',
        ],
        'php' => [
            'url'         => 'php',
            'title'       => 'blog.maxham.de - all PHP blogposts',
            'items'       => [Post::class, 'getPhpFeedItems'],
            'description' => 'All PHP blogposts on blog.maxham.de',
            'language'    => 'en-US',
            'format'      => 'atom',
            'view'        => 'feed::atom',
        ],
        'originals' => [
            'url'         => 'originals',
            'title'       => 'blog.maxham.de - all originally written blogposts',
            'items'       => [Post::class, 'getOriginalContentFeedItems'],
            'description' => 'All originally written blogposts on blog.maxham.de',
            'language'    => 'en-US',
            'format'      => 'atom',
            'view'        => 'feed::atom',
        ],
    ],
];
