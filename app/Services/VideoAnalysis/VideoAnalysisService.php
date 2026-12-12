<?php

namespace App\Services\VideoAnalysis;

use App\Models\VideoAnalysis;

class VideoAnalysisService
{
    public function driver(): VideoAnalysisDriver
    {
        return match (config('services.video_ai.driver', 'mock')) {
            'http', 'custom' => new HttpVideoAnalysisDriver(),
            default => new MockVideoAnalysisDriver(),
        };
    }

    /**
     * Run the configured driver and normalize its response for the database
     * and the upload/SEO interface.
     *
     * @param  array<string, mixed>  $context
     * @return array<string, mixed>
     */
    public function analyze(VideoAnalysis $analysis, array $context = []): array
    {
        $driver = $this->driver();
        $result = $this->normalize($driver->analyze($analysis, $context));

        // A real API often returns speech-to-text first. In that case, run the
        // local heuristic analyzer over the transcript so the upload form still
        // receives keywords, tags, titles, and a description draft.
        if ($driver->name() !== 'mock') {
            $result = $this->enrichWithHeuristics($result, $analysis, $context);
        }

        return $result;
    }

    /**
     * Fill any gaps in a remote API response using the local heuristic driver.
     *
     * @param  array<string, mixed>  $result
     * @param  array<string, mixed>  $context
     * @return array<string, mixed>
     */
    private function enrichWithHeuristics(array $result, VideoAnalysis $analysis, array $context): array
    {
        $hasSignal = $result['transcript'] !== null
            || $result['keywords'] !== []
            || $result['description_suggestion'] !== null;

        if (! $hasSignal) {
            return $result;
        }

        $fallbackContext = array_merge($context, [
            'transcript' => $result['transcript'] ?? ($context['transcript'] ?? null),
        ]);

        $fallback = $this->normalize((new MockVideoAnalysisDriver())->analyze($analysis, $fallbackContext));

        foreach (['keywords', 'tags', 'title_suggestions', 'topics', 'scene_labels'] as $key) {
            if ($result[$key] === [] && ! empty($fallback[$key])) {
                $result[$key] = $fallback[$key];
            }
        }

        foreach (['summary', 'description_suggestion', 'language'] as $key) {
            if ($result[$key] === null && ! empty($fallback[$key])) {
                $result[$key] = $fallback[$key];
            }
        }

        if ($result['confidence'] === null) {
            $result['confidence'] = $fallback['confidence'];
        }

        $result['metadata']['heuristic_enrichment'] = true;

        return $result;
    }

    /**
     * @param  array<string, mixed>  $raw
     * @return array<string, mixed>
     */
    private function normalize(array $raw): array
    {
        $keywords = $this->stringList($raw['keywords'] ?? $raw['keyphrases'] ?? $raw['key_phrases'] ?? []);
        $tags = $this->stringList($raw['tags'] ?? $raw['hashtags'] ?? []);

        if ($keywords === []) {
            $keywords = $tags;
        }

        if ($tags === []) {
            $tags = $keywords;
        }

        $confidence = is_numeric($raw['confidence'] ?? null) ? (float) $raw['confidence'] : null;

        // Accept both 0-1 and 0-100 confidence scales from different APIs.
        if ($confidence !== null && $confidence <= 1) {
            $confidence *= 100;
        }

        return [
            'transcript' => $this->nullableString($raw['transcript'] ?? $raw['speech'] ?? null),
            'summary' => $this->nullableString($raw['summary'] ?? $raw['overview'] ?? null),
            'description_suggestion' => $this->nullableString(
                $raw['description_suggestion'] ?? $raw['description'] ?? $raw['suggested_description'] ?? null
            ),
            'title_suggestions' => $this->stringList(
                $raw['title_suggestions'] ?? $raw['titles'] ?? $raw['suggested_titles'] ?? []
            ),
            'keywords' => array_slice($keywords, 0, 20),
            'tags' => array_slice($tags, 0, 30),
            'topics' => array_slice($this->stringList($raw['topics'] ?? $raw['subjects'] ?? []), 0, 12),
            'scene_labels' => $this->normalizeScenes($raw['scene_labels'] ?? $raw['scenes'] ?? []),
            'language' => $this->nullableString($raw['language'] ?? null),
            'confidence' => $confidence !== null ? round($confidence, 2) : null,
            'metadata' => is_array($raw['metadata'] ?? null) ? $raw['metadata'] : [],
        ];
    }

    /**
     * @return array<int, string>
     */
    private function stringList(mixed $value): array
    {
        if (is_string($value)) {
            $value = preg_split('/[,\n]+/', $value) ?: [];
        }

        if (! is_array($value)) {
            return [];
        }

        $items = [];

        foreach ($value as $item) {
            if (is_string($item) || is_numeric($item)) {
                $item = trim((string) $item);
                if ($item !== '') {
                    $items[] = $item;
                }
            }
        }

        return array_values(array_unique($items));
    }

    private function nullableString(mixed $value): ?string
    {
        if (! is_string($value) && ! is_numeric($value)) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    /**
     * @return array<int, array{label: string, excerpt: string}>
     */
    private function normalizeScenes(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        $scenes = [];

        foreach ($value as $scene) {
            if (is_string($scene) || is_numeric($scene)) {
                $label = trim((string) $scene);
                if ($label !== '') {
                    $scenes[] = ['label' => $label, 'excerpt' => ''];
                }
                continue;
            }

            if (is_array($scene)) {
                $label = $this->nullableString($scene['label'] ?? $scene['name'] ?? null);
                if ($label !== null) {
                    $scenes[] = [
                        'label' => $label,
                        'excerpt' => $this->nullableString($scene['excerpt'] ?? $scene['text'] ?? $scene['summary'] ?? null) ?? '',
                    ];
                }
            }
        }

        return array_slice($scenes, 0, 12);
    }
}
