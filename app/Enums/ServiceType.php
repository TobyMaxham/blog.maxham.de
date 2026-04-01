<?php

namespace App\Enums;

enum ServiceType: string
{
    case TWITTER = 'twitter';
    case X = 'x';
    case BLUESKY = 'bluesky';
    case MASTODON = 'mastodon';
    case CLOUDFLARE = 'cloudflare';
    case ANTHROPIC = 'anthropic';
    case OPENAI = 'openai';
    case BROWSERSHOT = 'browsershot';
}
