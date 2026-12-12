<?php

namespace App\Services\VideoAnalysis;

use App\Models\VideoAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

/**
 * Sends the uploaded video and its context to a configurable
 * video-understanding API.
 *
 * The remote service is expected to return JSON. A top-level "data",
 * "result", or "analysis" envelope is supported, and common field aliases
 * (titles, hashtags, description, ...) are handled by VideoAnalysisService.
 */
class HttpVideoAnalysisDriver implements VideoAnalysisDriver
{
    public function name(): string
    {
        return (string) config('services.video_ai.driver', 'http');
    }

    public function analyze(VideoAnalysis $analysis, array $context = []): array
    {
        $endpoint = config('services.video_ai.endpoint');

        if (! $endpoint) {
            throw new VideoAnalysisException('No video analysis endpoint is configured. Set VIDEO_AI_ENDPOINT in your environment.');
        }

        $disk = Storage::disk($analysis->disk ?: config('services.video_ai.disk', 'local'));

        if (! $disk->exists($analysis->disk_path)) {
            throw new VideoAnalysisException('The uploaded video could not be found on disk.');
        }

        $stream = $disk->readStream($analysis->disk_path);

        if (! is_resource($stream)) {
            throw new VideoAnalysisException('The uploaded video could not be opened for analysis.');
        }

        try {
            $request = Http::acceptJson()
                ->timeout((int) config('services.video_ai.timeout', 120))
                ->attach('video', $stream, $analysis->original_name);

            $apiKey = config('services.video_ai.api_key');
            if ($apiKey) {
                $request = $request->withToken($apiKey);
            }

            $response = $request->post($endpoint, array_filter([
                'title' => $context['title'] ?? null,
                'description' => $context['description'] ?? null,
                'category' => $context['category'] ?? null,
                'transcript' => $context['transcript'] ?? null,
                'language' => $context['language'] ?? null,
                'original_name' => $analysis->original_name,
                'mime_type' => $analysis->mime_type,
                'response_format' => 'json',
            ], fn ($value) => $value !== null && $value !== ''));
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        if ($response->failed()) {
            throw new VideoAnalysisException('The video analysis service returned an error (HTTP '.$response->status().').');
        }

        $payload = $response->json();

        if (! is_array($payload)) {
            throw new VideoAnalysisException('The video analysis service returned an invalid response.');
        }

        return $payload['data'] ?? $payload['result'] ?? $payload['analysis'] ?? $payload;
    }
}
