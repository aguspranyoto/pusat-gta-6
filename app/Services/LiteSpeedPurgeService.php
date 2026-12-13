<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class LiteSpeedPurgeService
{
    /** @var list<string> */
    private array $queuedTags = [];

    /**
     * @param  list<string>  $tags
     */
    public function purgeTags(array $tags): void
    {
        foreach ($tags as $tag) {
            $clean = preg_replace('/[^a-z0-9_-]/i', '', $tag);

            if ($clean !== null && $clean !== '' && ! in_array($clean, $this->queuedTags, true)) {
                $this->queuedTags[] = $clean;
            }
        }
    }

    public function forgetAppCaches(string ...$keys): void
    {
        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }

    public function purgeAllPortalCaches(): void
    {
        $this->forgetAppCaches(
            'home.featured_articles',
            'home.latest_articles',
            'home.active_threads',
            'home.popular_mods',
            'home.popular_fan_arts',
            'home.stats',
            'forum.categories_with_counts',
            'map.active_markers_json',
            'sponsored.active_slots',
        );

        $this->purgeTags(['home', 'module_articles', 'module_forum', 'module_mods', 'module_gallery', 'module_map']);
    }

    /**
     * @return list<string>
     */
    public function consumeQueuedTags(): array
    {
        $tags = $this->queuedTags;
        $this->queuedTags = [];

        return $tags;
    }
}
