<?php

namespace App\Services\VideoAnalysis;

use App\Models\VideoAnalysis;

interface VideoAnalysisDriver
{
    /**
     * Human readable driver name stored with the analysis.
     */
    public function name(): string;

    /**
     * Read the uploaded video (or its supporting context) and return
     * keywords, tags, titles, a description draft, and a transcript.
     *
     * @param  array<string, mixed>  $context
     * @return array<string, mixed>
     */
    public function analyze(VideoAnalysis $analysis, array $context = []): array;
}
