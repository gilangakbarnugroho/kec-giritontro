<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WordPressFeedService
{
    public function getLandingFeed(): array
    {
        $minutes = max(1, (int) config('giritontro.wp_cache_minutes', 15));

        return Cache::remember('giritontro.wp_landing_feed', now()->addMinutes($minutes), function () {
            $baseUrl = rtrim((string) config('giritontro.wp_api_url', ''), '/');
            if ($baseUrl === '') {
                return $this->emptyFeed();
            }

            try {
                $catIds = $this->resolveCategoryIds($baseUrl, ['pengumuman', 'agenda', 'ppid']);

                $excludeIds = array_values(array_filter([
                    $catIds['pengumuman'] ?? null,
                    $catIds['agenda'] ?? null,
                ]));

                $berita = $this->fetchPosts($baseUrl, [
                    'per_page' => 4,
                    '_embed' => 'wp:featuredmedia',
                    'categories_exclude' => $excludeIds ? implode(',', $excludeIds) : null,
                ]);

                $pengumuman = ! empty($catIds['pengumuman'])
                    ? $this->fetchPosts($baseUrl, ['per_page' => 5, 'categories' => $catIds['pengumuman']])
                    : [];

                $agenda = ! empty($catIds['agenda'])
                    ? $this->fetchPosts($baseUrl, ['per_page' => 5, 'categories' => $catIds['agenda']])
                    : [];

                $ppid = ! empty($catIds['ppid'])
                    ? $this->fetchPosts($baseUrl, ['per_page' => 4, 'categories' => $catIds['ppid']])
                    : $this->fetchPages($baseUrl, ['per_page' => 4, 'search' => 'ppid']);

                return [
                    'connected' => true,
                    'berita' => $berita,
                    'pengumuman' => $pengumuman,
                    'agenda' => $agenda,
                    'ppid' => $ppid,
                ];
            } catch (\Throwable $e) {
                return $this->emptyFeed();
            }
        });
    }

    private function emptyFeed(): array
    {
        return [
            'connected' => false,
            'berita' => [],
            'pengumuman' => [],
            'agenda' => [],
            'ppid' => [],
        ];
    }

    private function resolveCategoryIds(string $baseUrl, array $slugs): array
    {
        $response = Http::timeout(4)->acceptJson()->get("{$baseUrl}/categories", [
            'slug' => implode(',', $slugs),
            'per_page' => 20,
        ]);

        if (! $response->ok() || ! is_array($response->json())) {
            return [];
        }

        $map = [];
        foreach ($response->json() as $cat) {
            if (! empty($cat['slug']) && ! empty($cat['id'])) {
                $map[$cat['slug']] = (int) $cat['id'];
            }
        }

        return $map;
    }

    private function fetchPosts(string $baseUrl, array $query): array
    {
        $params = array_filter($query, fn ($v) => $v !== null && $v !== '');
        $response = Http::timeout(4)->acceptJson()->get("{$baseUrl}/posts", $params);

        if (! $response->ok() || ! is_array($response->json())) {
            return [];
        }

        return array_map(fn (array $item) => $this->mapItem($item), $response->json());
    }

    private function fetchPages(string $baseUrl, array $query): array
    {
        $response = Http::timeout(4)->acceptJson()->get("{$baseUrl}/pages", $query);

        if (! $response->ok() || ! is_array($response->json())) {
            return [];
        }

        return array_map(fn (array $item) => $this->mapItem($item), $response->json());
    }

    private function mapItem(array $item): array
    {
        $title = html_entity_decode(strip_tags((string) ($item['title']['rendered'] ?? '')), ENT_QUOTES, 'UTF-8');
        $excerpt = html_entity_decode(strip_tags((string) ($item['excerpt']['rendered'] ?? '')), ENT_QUOTES, 'UTF-8');
        $excerpt = trim(preg_replace('/\s+/', ' ', $excerpt));
        if (mb_strlen($excerpt) > 130) {
            $excerpt = mb_substr($excerpt, 0, 127).'…';
        }

        $date = null;
        if (! empty($item['date'])) {
            try {
                $date = Carbon::parse($item['date'])->translatedFormat('d M Y');
            } catch (\Throwable) {
                $date = null;
            }
        }

        $image = $item['_embedded']['wp:featuredmedia'][0]['source_url'] ?? null;

        return [
            'title' => $title ?: 'Tanpa Judul',
            'excerpt' => $excerpt,
            'link' => (string) ($item['link'] ?? config('giritontro.website_url')),
            'date' => $date,
            'image' => $image,
        ];
    }
}
