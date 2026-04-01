<?php

namespace App\Services;

use App\Enums\ServiceType;

class ServiceActive
{
    private static array $requiredKeys = [
        'twitter'    => ['consumer_key', 'consumer_secret', 'access_token', 'access_token_secret'],
        'bluesky'    => ['username', 'password'],
        'mastodon'   => ['token'],
        'cloudflare' => ['zone_id', 'api_token'],
        'anthropic', 'openai', 'browsershot' => true,
        // 'stripe' => ['secret', 'webhook_secret'],
    ];

    private static array $aliases = [
        'x' => 'twitter',
    ];

    public static function active(ServiceType $service, bool $inProduction = true): bool
    {
        if ($inProduction && ! app()->environment('production')) {
            return false;
        }

        $service = self::$aliases[$service->value] ?? $service->value;

        $keys = self::$requiredKeys[$service] ?? null;

        if (null === $keys) {
            return false;
        }

        // check if static function for service exists
        if (method_exists(self::class, $service)) {
            return call_user_func([self::class, $service]);
        }

        return collect($keys)->every(
            fn (string $key) => ! empty(config("services.{$service}.{$key}"))
        );
    }

    private static function anthropic(): bool
    {
        return ! empty(config('blog.ai.anthropic.model'))
            && ! empty(config('ai.providers.anthropic.key'));
    }

    private static function openai(): bool
    {
        return ! empty(config('blog.ai.openai.model'))
            && ! empty(config('ai.providers.openai.key'));
    }

    private static function browsershot(): bool
    {
        return false;
    }
}
