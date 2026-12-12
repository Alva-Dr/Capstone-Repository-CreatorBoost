<?php

namespace App\Services\VideoAnalysis;

use App\Models\VideoAnalysis;
use Illuminate\Support\Str;

/**
 * Local, dependency-free analyzer used until a real video-understanding API
 * is connected. It mines the upload details and any supplied transcript for
 * keywords, tags, titles, and a description draft.
 */
class MockVideoAnalysisDriver implements VideoAnalysisDriver
{
    private const STOPWORDS = [
        'a', 'about', 'above', 'after', 'again', 'against', 'all', 'am', 'an', 'and', 'any', 'are', 'aren',
        'as', 'at', 'be', 'because', 'been', 'before', 'being', 'below', 'between', 'both', 'but', 'by',
        'can', 'cannot', 'could', 'did', 'do', 'does', 'doing', 'down', 'during', 'each', 'few', 'for',
        'from', 'further', 'had', 'has', 'have', 'having', 'he', 'her', 'here', 'hers', 'herself', 'him',
        'himself', 'his', 'how', 'i', 'if', 'in', 'into', 'is', 'it', 'its', 'itself', 'just', 'me',
        'more', 'most', 'my', 'myself', 'no', 'nor', 'not', 'now', 'of', 'off', 'on', 'once', 'only',
        'or', 'other', 'our', 'ours', 'ourselves', 'out', 'over', 'own', 'same', 'she', 'should', 'so',
        'some', 'such', 'than', 'that', 'the', 'their', 'theirs', 'them', 'themselves', 'then', 'there',
        'these', 'they', 'this', 'those', 'through', 'to', 'too', 'under', 'until', 'up', 'very', 'was',
        'we', 'were', 'what', 'when', 'where', 'which', 'while', 'who', 'whom', 'why', 'will', 'with',
        'you', 'your', 'yours', 'yourself', 'yourselves', 'get', 'got', 'make', 'made', 'also', 'like',
        'want', 'know', 'one', 'two', 'new', 'video', 'watch', 'today', 'thing', 'things', 'really',
    ];

    private const FILIPINO_STOPWORDS = ['ang', 'mga', 'ng', 'sa', 'at', 'para', 'ito', 'iyan', 'ko', 'mo', 'siya', 'naman', 'lang'];

    public function name(): string
    {
        return 'mock';
    }

    public function analyze(VideoAnalysis $analysis, array $context = []): array
    {
        $title = trim((string) ($context['title'] ?? ''));
        $description = trim((string) ($context['description'] ?? ''));
        $category = trim((string) ($context['category'] ?? ''));
        $transcript = trim((string) ($context['transcript'] ?? ''));
        $language = $this->detectLanguage($context['language'] ?? null, $transcript.' '.$title.' '.$description);

        $filename = pathinfo($analysis->original_name, PATHINFO_FILENAME);
        $filename = trim(preg_replace('/[_\-.]+/', ' ', $filename) ?? '');

        $tokens = $this->tokenize(implode(' ', array_filter([$title, $category, $description, $transcript, $filename])));
        $ranked = $this->rankPhrases($tokens, [$title, $category]);

        $keywords = array_slice($ranked, 0, 12);
        $tags = $this->buildTags($keywords, $category, $language);
        $topics = array_slice($this->topUnigrams($tokens), 0, 5);
        $summary = $this->summarize($transcript, $description, $title, $category);
        $titles = $this->buildTitles($title, $keywords, $category);
        $descriptionSuggestion = $this->buildDescription($summary, $topics, $tags);
        $scenes = $this->buildScenes($transcript);

        $confidence = 48;
        $confidence += $title !== '' ? 12 : 0;
        $confidence += $description !== '' ? 8 : 0;
        $confidence += $category !== '' ? 7 : 0;
        $confidence += $transcript !== '' ? 20 : 0;
        $confidence += count($keywords) >= 6 ? 5 : 0;
        $confidence = min($confidence, 95);

        return [
            'transcript' => $transcript !== '' ? $transcript : null,
            'summary' => $summary,
            'description_suggestion' => $descriptionSuggestion,
            'title_suggestions' => $titles,
            'keywords' => $keywords,
            'tags' => $tags,
            'topics' => $topics,
            'scene_labels' => $scenes,
            'language' => $language,
            'confidence' => $confidence,
            'metadata' => [
                'source' => $transcript !== '' ? 'transcript' : 'upload_metadata',
                'word_count' => str_word_count(implode(' ', [$title, $description, $transcript])),
                'note' => 'Demo heuristic analysis. Set VIDEO_AI_DRIVER=http and VIDEO_AI_ENDPOINT to use a real video-understanding API.',
            ],
        ];
    }

    /**
     * @return array<int, string>
     */
    private function tokenize(string $text): array
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text) ?? '';
        $words = preg_split('/\s+/u', trim($text)) ?: [];

        return array_values(array_filter($words, function (string $word): bool {
            return $word !== ''
                && ! in_array($word, self::STOPWORDS, true)
                && ! in_array($word, self::FILIPINO_STOPWORDS, true)
                && mb_strlen($word) >= 2;
        }));
    }

    /**
     * Score unigrams, bigrams, and trigrams from the available text.
     *
     * @param  array<int, string>  $tokens
     * @param  array<int, string>  $seeds
     * @return array<int, string>
     */
    private function rankPhrases(array $tokens, array $seeds): array
    {
        $scores = [];
        $count = count($tokens);

        for ($size = 1; $size <= 3; $size++) {
            $weight = match ($size) {
                1 => 1.0,
                2 => 1.8,
                default => 2.6,
            };

            for ($i = 0; $i <= $count - $size; $i++) {
                $parts = array_slice($tokens, $i, $size);
                $phrase = implode(' ', $parts);

                if (mb_strlen($phrase) < 4) {
                    continue;
                }

                // A long phrase made only of tiny fragments is usually noise.
                if ($size > 1 && mb_strlen(str_replace(' ', '', $phrase)) < 6) {
                    continue;
                }

                $scores[$phrase] = ($scores[$phrase] ?? 0) + $weight;
            }
        }

        // Make sure the creator's existing title and category are strongly represented.
        $seedText = mb_strtolower(implode(' ', $seeds));
        foreach ($scores as $phrase => $score) {
            if ($seedText !== '' && str_contains($seedText, $phrase)) {
                $scores[$phrase] = $score * 2.4;
            }
        }

        foreach ($seeds as $seed) {
            $normalized = trim(preg_replace('/\s+/', ' ', mb_strtolower($seed)) ?? '');
            if ($normalized !== '' && mb_strlen($normalized) >= 4 && str_word_count($normalized) <= 10) {
                $scores[$normalized] = ($scores[$normalized] ?? 0) + 12;
            }
        }

        arsort($scores);

        $phrases = [];
        foreach (array_keys($scores) as $phrase) {
            if (! in_array($phrase, $phrases, true)) {
                $phrases[] = $phrase;
            }
            if (count($phrases) >= 30) {
                break;
            }
        }

        return $phrases;
    }

    /**
     * @param  array<int, string>  $tokens
     * @return array<int, string>
     */
    private function topUnigrams(array $tokens): array
    {
        $counts = [];
        foreach ($tokens as $token) {
            if (mb_strlen($token) < 4) {
                continue;
            }
            $counts[$token] = ($counts[$token] ?? 0) + 1;
        }

        arsort($counts);

        return array_keys($counts);
    }

    /**
     * @param  array<int, string>  $keywords
     * @return array<int, string>
     */
    private function buildTags(array $keywords, string $category, string $language): array
    {
        $tags = [];

        foreach ($keywords as $keyword) {
            $tags[] = $keyword;
        }

        if ($category !== '') {
            $tags[] = mb_strtolower($category);
        }

        $tags[] = 'youtube seo';
        $tags[] = 'content creator';
        $tags[] = 'video marketing';
        $tags[] = 'keyword research';

        if ($language === 'fil' || $language === 'ceb') {
            $tags[] = 'pinoy creator';
        }

        $tags[] = 'youtube tips';

        return array_slice(array_values(array_unique(array_filter($tags))), 0, 15);
    }

    /**
     * @param  array<int, string>  $keywords
     * @return array<int, string>
     */
    private function buildTitles(string $title, array $keywords, string $category): array
    {
        $base = $title !== ''
            ? $title
            : Str::title($keywords[0] ?? 'Your Next Video');
        $topic = mb_strtolower($keywords[0] ?? $base);
        $categoryLabel = $category !== '' ? $category : 'Creator';

        $titles = [
            $base,
            $base.' | '.$categoryLabel.' Guide',
            'How to '.$topic.' (Beginner Guide)',
            $base.': What You Need to Know',
            $base.' — Tips, Tools & Examples',
        ];

        return array_slice(array_values(array_unique(array_filter($titles))), 0, 5);
    }

    private function summarize(string $transcript, string $description, string $title, string $category): string
    {
        $source = $transcript !== '' ? $transcript : $description;

        if ($source !== '') {
            $sentences = preg_split('/(?<=[.!?])\s+/u', trim($source)) ?: [];
            $summary = trim(implode(' ', array_slice($sentences, 0, 2)));

            if ($summary !== '') {
                return Str::limit($summary, 280);
            }
        }

        $label = $category !== '' ? $category : 'video';
        $name = $title !== '' ? $title : 'this upload';

        return "A {$label} video covering {$name}, ready for keyword and metadata optimization.";
    }

    /**
     * @param  array<int, string>  $topics
     * @param  array<int, string>  $tags
     */
    private function buildDescription(string $summary, array $topics, array $tags): string
    {
        $bullets = array_slice($topics ?: $tags, 0, 4);
        $lines = [$summary, '', "In this video, we'll cover:"];

        foreach ($bullets as $bullet) {
            $lines[] = '• '.Str::title($bullet);
        }

        $hashtags = array_map(function (string $tag): string {
            return '#'.preg_replace('/[^A-Za-z0-9]+/', '', Str::title($tag));
        }, array_slice($tags, 0, 5));

        $lines[] = '';
        $lines[] = '👍 Like, comment, and subscribe for more creator tips.';
        $lines[] = implode(' ', array_filter($hashtags));

        return implode("\n", $lines);
    }

    /**
     * @return array<int, array{label: string, excerpt: string}>
     */
    private function buildScenes(string $transcript): array
    {
        if ($transcript === '') {
            return [];
        }

        $sentences = preg_split('/(?<=[.!?])\s+/u', trim($transcript)) ?: [];
        $sentences = array_values(array_filter($sentences));

        if (count($sentences) < 2) {
            return [];
        }

        $chunks = array_chunk($sentences, max(1, (int) ceil(count($sentences) / 4)));
        $labels = ['Opening hook', 'Main segment', 'Supporting detail', 'Closing & call to action'];
        $scenes = [];

        foreach (array_slice($chunks, 0, 4) as $index => $chunk) {
            $scenes[] = [
                'label' => $labels[$index] ?? 'Segment '.($index + 1),
                'excerpt' => Str::limit(implode(' ', $chunk), 180),
            ];
        }

        return $scenes;
    }

    private function detectLanguage(?string $requested, string $text): string
    {
        if ($requested !== null && $requested !== '' && $requested !== 'auto') {
            return $requested;
        }

        $lower = mb_strtolower($text);
        $filipinoHits = 0;

        foreach (self::FILIPINO_STOPWORDS as $word) {
            $filipinoHits += preg_match('/\b'.preg_quote($word, '/').'\b/u', $lower) ? 1 : 0;
        }

        return $filipinoHits >= 3 ? 'fil' : 'en';
    }
}
