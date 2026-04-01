<?php

return [
    'name'           => 'TobyMaxham',
    'author'         => 'Toby Maxham',
    'author_email'   => 'blog@maxham.de',
    'name_large'     => 'BLOG.MAXHAM.DE',
    'name_small'     => 'blog.maxham.de',
    'author_tagline' => 'Building web applications with Laravel & Vue',
    'search_index'   => 'maxham',
    'seo'            => [
        'title'       => 'Toby Maxham\'s blog on Laravel, PHP & Web Development',
        'description' => 'Toby writes about Laravel, PHP and building real-world applications. Sharing insights from developing scalable systems, APIs and developer-focused tools.',
        'tags'        => ['Laravel', 'Zhylon', 'PHP'], // should not be more than three
    ],
    'advertising' => [
        'contact_mail' => 'blog@maxham.de',
    ],
    'newsletter' => [
        'name_light' => 'maxham.de newsletter',
    ],
    'special_posts' => [
        'uses_post' => 2323,
    ],
    'socials' => [
        'github_handle' => 'TobyMaxham',
        'github_url'    => 'https://github.com/TobyMaxham',
        'x_handle'      => 'TobyMaxham',
        'x_link'        => 'https://x.com/TobyMaxham',
    ],
    'analytics' => [
        'site_id' => 'h:yw6MKovAP4A0Rempjx',
    ],
    'giscus' => [
        'repo'              => 'TobyMaxham/blog-maxham-de-comments',
        'repo_id'           => 'R_kgDOR2AbMQ',
        'category'          => 'Announcements',
        'category_id'       => 'DIC_kwDOR2AbMc4C5tfX',
        'mapping'           => 'pathname',
        'strict'            => '0',
        'reactions_enabled' => '1',
        'emit_metadata'     => '0',
        'input_position'    => 'top',
        'theme'             => 'light',
        'lang'              => 'en',
        'loading'           => 'lazy',
        'crossorigin'       => 'anonymous',
    ],
    'ai' => [
        'anthropic' => [
            'model' => env('ANTHROPIC_MODEL', 'claude-haiku-4-5-20251001'),
        ],
        'openai' => [
            'model' => env('OPENAI_MODEL', 'text-embedding-3-small'),
        ],
    ],
];
